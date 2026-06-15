<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AiChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Envoie un message au LLM configuré et retourne la réponse.
     * Supporte : Groq, NVIDIA NIM, Kimi (Moonshot), OpenAI
     */
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message'           => 'required|string|min:1|max:1000',
            'history'           => 'nullable|array|max:20',
            'history.*.role'    => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:2000',
        ]);

        $provider = config('services.ai.provider', 'groq');
        $apiKey   = config('services.ai.api_key', '');

        if (empty($apiKey)) {
            return response()->json([
                'reply'       => $this->noKeyMessage($provider),
                'configured'  => false,
            ]);
        }

        $user    = Auth::user();
        $system  = $this->buildSystemContext($user);
        $history = $validated['history'] ?? [];

        // Construction des messages (format OpenAI-compatible — Groq, NVIDIA, Kimi utilisent tous ce format)
        $messages = [['role' => 'system', 'content' => $system]];

        foreach ($history as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }
        $messages[] = ['role' => 'user', 'content' => $validated['message']];

        // Paramètres selon le provider
        [$endpoint, $model, $headers] = $this->getProviderConfig($provider, $apiKey);

        try {
            $response = Http::timeout(30)
                ->withoutVerifying()
                ->withHeaders($headers)
                ->post($endpoint, [
                    'model'       => $model,
                    'messages'    => $messages,
                    'temperature' => 0.7,
                    'max_tokens'  => 1024,
                ]);

            if ($response->failed()) {
                \Log::error('AI API error', [
                    'provider' => $provider,
                    'status'   => $response->status(),
                    'body'     => $response->body(),
                ]);

                $errMsg = $response->json()['error']['message']
                       ?? $response->json()['detail']
                       ?? 'Erreur inconnue';

                return response()->json([
                    'error' => "Erreur du service IA ({$response->status()}) : {$errMsg}",
                ], 503);
            }

            $reply = $response->json()['choices'][0]['message']['content']
                     ?? 'Je n\'ai pas pu générer une réponse. Reformulez votre question.';

            return response()->json([
                'reply'      => trim($reply),
                'configured' => true,
                'provider'   => $provider,
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'error' => 'Impossible de joindre le service IA. Vérifiez votre connexion internet.',
            ], 503);
        }
    }

    /**
     * Retourne l'endpoint, le modèle et les headers selon le provider.
     */
    private function getProviderConfig(string $provider, string $apiKey): array
    {
        return match($provider) {

            'groq' => [
                'https://api.groq.com/openai/v1/chat/completions',
                config('services.ai.model') ?: 'llama-3.1-8b-instant',
                [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ],

            'nvidia' => [
                'https://integrate.api.nvidia.com/v1/chat/completions',
                config('services.ai.model') ?: 'meta/llama-3.1-8b-instruct',
                [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ],

            'kimi' => [
                'https://api.moonshot.cn/v1/chat/completions',
                config('services.ai.model') ?: 'moonshot-v1-8k',
                [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ],

            'openai' => [
                'https://api.openai.com/v1/chat/completions',
                config('services.ai.model') ?: 'gpt-4o-mini',
                [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ],

            default => [
                'https://api.groq.com/openai/v1/chat/completions',
                config('services.ai.model') ?: 'llama-3.1-8b-instant',
                ['Authorization' => 'Bearer ' . $apiKey, 'Content-Type' => 'application/json'],
            ],
        };
    }

    /**
     * Construit le prompt système personnalisé selon le rôle.
     */
    private function buildSystemContext($user): string
    {
        $name = $user->name;
        $role = $user->role ?? 'student';
        $date = now()->locale('fr')->isoFormat('D MMMM YYYY');

        $base = <<<PROMPT
Tu es EduBot, l'assistant IA intégré à la plateforme d'apprentissage EduTech.
Tu réponds toujours en français, de manière claire, bienveillante et pédagogique.
Date : {$date}. Utilisateur : {$name} (rôle : {$role}).

Règles :
- Reste dans le domaine de l'éducation et de la plateforme EduTech.
- Si la question est hors-sujet (politique, etc.), redirige poliment vers l'apprentissage.
- Utilise des exemples concrets et des listes quand c'est utile.
- Formate avec Markdown (gras, listes, code) quand pertinent.
- Sois concis mais complet.
PROMPT;

        $roleCtx = match($role) {
            'student' => $this->studentContext($user),
            'teacher' => $this->teacherContext($user),
            'admin'   => "Tu aides l'administrateur avec la gestion de la plateforme, les utilisateurs, les cours et les statistiques.",
            default   => '',
        };

        return $base . "\n\n" . $roleCtx;
    }

    private function studentContext($user): string
    {
        $courses = \App\Models\Enrollment::where('user_id', $user->id)
            ->with('course:id,title')
            ->latest()->take(5)->get()
            ->map(fn($e) => '- ' . $e->course->title)
            ->join("\n");

        return "Cours inscrits :\n{$courses}\n\nAide l'étudiant avec : explications de concepts, conseils d'apprentissage, préparation aux quiz, motivation et fonctionnalités de la plateforme.";
    }

    private function teacherContext($user): string
    {
        $courses = \App\Models\Course::where('teacher_id', $user->id)
            ->select('id', 'title', 'status')->latest()->take(5)->get()
            ->map(fn($c) => "- {$c->title} ({$c->status})")
            ->join("\n");

        return "Cours de l'enseignant :\n{$courses}\n\nAide le formateur avec : conception pédagogique, création de quiz, engagement des étudiants, meilleures pratiques d'enseignement en ligne.";
    }

    private function noKeyMessage(string $provider): string
    {
        $links = [
            'groq'   => 'console.groq.com (gratuit, clé en 1 min)',
            'nvidia' => 'build.nvidia.com (1000 crédits gratuits)',
            'kimi'   => 'platform.moonshot.cn',
            'openai' => 'platform.openai.com',
        ];
        $link = $links[$provider] ?? 'votre provider';

        return "⚠️ **L'assistant IA n'est pas encore configuré.**\n\nPour l'activer :\n1. Obtenez une clé API gratuite sur **{$link}**\n2. Ajoutez dans `.env` :\n```\nAI_PROVIDER={$provider}\nAI_API_KEY=votre_clé\n```\n3. Lancez `php artisan config:clear`";
    }
}
