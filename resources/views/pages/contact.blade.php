@extends('layouts.app')

@section('title', 'Contact — EduTech')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 animate-fade-in">

    <div class="text-center mb-10">
        <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-card-md">
            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Contactez-nous</h1>
        <p class="text-lg text-slate-500">Notre équipe vous répond dans les 24 heures.</p>
    </div>

    <!-- Contact info cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        @foreach([
            ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'bg' => 'bg-blue-50', 'color' => 'text-blue-600', 'label' => 'Email', 'val' => 'contact@edutech.africa'],
            ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'bg' => 'bg-emerald-50', 'color' => 'text-emerald-600', 'label' => 'Localisation', 'val' => 'Dakar, Sénégal'],
            ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-purple-50', 'color' => 'text-purple-600', 'label' => 'Réponse', 'val' => 'Sous 24 heures'],
        ] as $c)
        <div class="card p-4 text-center">
            <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center mx-auto mb-2">
                <svg class="h-5 w-5 {{ $c['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $c['icon'] }}"/>
                </svg>
            </div>
            <p class="text-xs font-semibold text-slate-600">{{ $c['label'] }}</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $c['val'] }}</p>
        </div>
        @endforeach
    </div>

    <!-- Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800">Envoyer un message</h3>
        </div>
        <div class="card-body">
            <form class="space-y-5" onsubmit="event.preventDefault(); alert('Votre message a été envoyé. Nous vous répondrons dans les plus brefs délais.')">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label" for="contact_name">Nom complet</label>
                        <input id="contact_name" type="text" placeholder="Votre nom" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="contact_email">Email</label>
                        <input id="contact_email" type="email" placeholder="votre@email.com" class="form-input">
                    </div>
                </div>

                <div>
                    <label class="form-label" for="contact_subject">Sujet</label>
                    <select id="contact_subject" class="form-select">
                        <option value="">Choisissez un sujet</option>
                        <option>Question sur un cours</option>
                        <option>Problème technique</option>
                        <option>Devenir enseignant</option>
                        <option>Partenariat</option>
                        <option>Autre</option>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="contact_message">Message</label>
                    <textarea id="contact_message" rows="5"
                              placeholder="Décrivez votre question ou problème..."
                              class="form-input resize-none"></textarea>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-sm hover:shadow-md">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Envoyer le message
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
