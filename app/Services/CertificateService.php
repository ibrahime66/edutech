<?php

namespace App\Services;

use App\Models\{User, Course, Certificate, Enrollment, ProgressRecord, QuizResult};
use App\Jobs\GenerateCertificatePdfJob;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    /**
     * Vérifie si un étudiant est éligible pour un certificat
     */
    public function isEligible(User $user, Course $course): bool
    {
        // Vérifier que l'étudiant est inscrit
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
        
        if (!$enrollment) {
            return false;
        }
        
        // Vérifier progression 100%
        if (!$this->isCourseCompleted($user, $course)) {
            return false;
        }
        
        // Vérifier que tous les quiz sont réussis
        if (!$this->allQuizzesPassed($user, $course)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Vérifie si le cours est 100% complété
     */
    private function isCourseCompleted(User $user, Course $course): bool
    {
        $totalLessons = $course->modules()
            ->with('lessons')
            ->get()
            ->pluck('lessons')
            ->flatten()
            ->count();
        
        if ($totalLessons === 0) {
            return false;
        }
        
        $completedLessons = ProgressRecord::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($course) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('modules', 'lessons.module_id', '=', 'modules.id')
                    ->where('modules.course_id', $course->id);
            })
            ->where('completed', true)
            ->count();
        
        return $completedLessons >= $totalLessons;
    }
    
    /**
     * Vérifie que tous les quiz du cours sont réussis
     */
    private function allQuizzesPassed(User $user, Course $course): bool
    {
        $quizzes = $course->quizzes;
        
        // Si pas de quiz, considéré comme réussi
        if ($quizzes->isEmpty()) {
            return true;
        }
        
        foreach ($quizzes as $quiz) {
            $passed = QuizResult::where('user_id', $user->id)
                ->where('quiz_id', $quiz->id)
                ->where('passed', true)
                ->exists();
            
            if (!$passed) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Génère un certificat pour un étudiant
     */
    public function generate(User $user, Course $course): ?Certificate
    {
        // Vérifier l'éligibilité
        if (!$this->isEligible($user, $course)) {
            return null;
        }
        
        // Vérifier si un certificat existe déjà
        $existing = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
        
        if ($existing) {
            // Si le PDF manque ou est vide, le régénérer
            $needsRegen = !$existing->pdf_path
                || !Storage::disk('public')->exists($existing->pdf_path)
                || Storage::disk('public')->size($existing->pdf_path) < 1000;
            if ($needsRegen) {
                try {
                    $pdfPath = $this->generatePDF($existing);
                    $existing->update(['pdf_path' => $pdfPath]);
                } catch (\Throwable $e) {
                    \Log::error('PDF regeneration failed', ['error' => $e->getMessage()]);
                }
            }
            return $existing;
        }
        
        // Calculer le score moyen des quiz
        $avgScore = $this->calculateAverageScore($user, $course);
        
        // Générer UUID unique
        $uuid = (string) Str::uuid();
        
        // Créer le certificat
        $certificate = Certificate::create([
            'user_id'       => $user->id,
            'course_id'     => $course->id,
            'uuid'          => $uuid,
            'score_obtained'=> $avgScore,
            'pdf_path'      => '',
            'issued_at'     => now(),
        ]);
        
        // Générer le PDF directement (synchrone) pour garantir la disponibilité immédiate
        try {
            $pdfPath = $this->generatePDF($certificate);
            $certificate->update(['pdf_path' => $pdfPath]);
        } catch (\Throwable $e) {
            \Log::error('PDF generation failed on create', [
                'certificate_id' => $certificate->id,
                'error'          => $e->getMessage(),
            ]);
            // Le job asynchrone prend le relais si la génération synchrone échoue
            GenerateCertificatePdfJob::dispatch($certificate);
        }

        // Mettre à jour l'enrollment
        Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->update([
                'completed_at'       => now(),
                'certificate_issued' => true,
                'certificate_uuid'   => $uuid,
            ]);
        
        return $certificate->fresh();
    }
    
    /**
     * Calcule le score moyen des quiz
     */
    private function calculateAverageScore(User $user, Course $course): float
    {
        $quizResults = QuizResult::where('user_id', $user->id)
            ->whereIn('quiz_id', $course->quizzes()->pluck('id'))
            ->where('passed', true)
            ->get();
        
        if ($quizResults->isEmpty()) {
            return 100.0; // Si pas de quiz, score parfait
        }
        
        // Prendre le meilleur score de chaque quiz
        $bestScores = [];
        foreach ($course->quizzes as $quiz) {
            $bestScore = $quizResults
                ->where('quiz_id', $quiz->id)
                ->max('score');
            
            if ($bestScore !== null) {
                $bestScores[] = $bestScore;
            }
        }
        
        return !empty($bestScores) ? round(array_sum($bestScores) / count($bestScores), 2) : 100.0;
    }
    
    /**
     * Génère le PDF du certificat (public pour usage depuis les Jobs)
     */
    public function generatePDF(Certificate $certificate): string
    {
        $certificate->load(['user', 'course.teacher']);

        // S'assurer que toutes les relations sont bien chargées
        if (!$certificate->user || !$certificate->course || !$certificate->course->teacher) {
            throw new \RuntimeException('Relations manquantes pour générer le PDF (user/course/teacher).');
        }

        $data = [
            'certificate' => $certificate,
            'student'     => $certificate->user,
            'course'      => $certificate->course,
            'teacher'     => $certificate->course->teacher,
            'issue_date'  => $certificate->issued_at->locale('fr')->isoFormat('D MMMM YYYY'),
        ];

        $pdf = Pdf::loadView('certificates.template', $data)
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'defaultFont'          => 'DejaVu Sans',
                'dpi'                  => 150,
                'debugKeepTemp'        => false,
            ]);

        $output = $pdf->output();

        // Vérification que le PDF n'est pas vide
        if (empty($output) || strlen($output) < 500) {
            throw new \RuntimeException('Le PDF généré est vide ou corrompu (taille : ' . strlen($output ?? '') . ' octets).');
        }

        // S'assurer que le répertoire existe
        Storage::disk('public')->makeDirectory('certificates');

        $filename = 'certificate-' . $certificate->uuid . '.pdf';
        $path     = 'certificates/' . $filename;

        Storage::disk('public')->put($path, $output);

        // Vérification après écriture
        $written = Storage::disk('public')->size($path);
        if ($written < 500) {
            throw new \RuntimeException("Le fichier PDF écrit est invalide ({$written} octets).");
        }

        return $path;
    }
    
    /**
     * Vérifie un certificat par UUID
     */
    public function verify(string $uuid): ?Certificate
    {
        return Certificate::with(['user', 'course'])
            ->where('uuid', $uuid)
            ->first();
    }
    
    /**
     * Régénère le PDF d'un certificat
     */
    public function regeneratePDF(Certificate $certificate): void
    {
        // Supprimer l'ancien PDF
        if ($certificate->pdf_path) {
            Storage::disk('public')->delete($certificate->pdf_path);
        }
        
        // Générer nouveau PDF
        $pdfPath = $this->generatePDF($certificate);
        $certificate->update(['pdf_path' => $pdfPath]);
    }
}
