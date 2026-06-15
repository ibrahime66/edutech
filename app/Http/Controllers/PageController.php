<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function help(): View
    {
        return view('pages.help');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|in:question,technical,course,account,other',
            'message' => 'required|string|min:20|max:5000',
        ], [
            'name.required'    => 'Le nom est obligatoire.',
            'email.required'   => 'L\'adresse e-mail est obligatoire.',
            'email.email'      => 'L\'adresse e-mail doit être valide.',
            'subject.required' => 'Veuillez sélectionner un sujet.',
            'subject.in'       => 'Sujet invalide.',
            'message.required' => 'Le message est obligatoire.',
            'message.min'      => 'Le message doit contenir au moins 20 caractères.',
        ]);

        // Log du message (en production, envoyer un email via Mail::to(...))
        \Log::info('Contact form submitted', [
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip'      => $request->ip(),
        ]);

        return redirect()->route('contact')
            ->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons sous 24h ouvrables.');
    }
}
