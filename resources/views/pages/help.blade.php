@extends('layouts.app')

@section('title', 'Centre d\'aide — EduTech')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 animate-fade-in">

    <div class="text-center mb-12">
        <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-card-md">
            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Centre d'aide</h1>
        <p class="text-lg text-slate-500 max-w-xl mx-auto">Trouvez des réponses à vos questions fréquentes.</p>
    </div>

    <!-- FAQ -->
    <div class="space-y-4" x-data="{ open: null }">
        @foreach([
            ['q' => 'Comment m\'inscrire à un cours ?', 'a' => 'Accédez au catalogue de cours, sélectionnez le cours qui vous intéresse, puis cliquez sur "S\'inscrire". L\'inscription est instantanée.'],
            ['q' => 'Les cours sont-ils gratuits ?', 'a' => 'Certains cours sont entièrement gratuits. D\'autres sont payants avec un tarif indiqué en FCFA. Consultez chaque cours pour voir son prix.'],
            ['q' => 'Comment obtenir un certificat ?', 'a' => 'Vous obtenez un certificat lorsque vous complétez 100% des leçons d\'un cours. Rendez-vous dans la section "Certificats" pour le générer et le télécharger en PDF.'],
            ['q' => 'Puis-je accéder aux cours sur mobile ?', 'a' => 'Oui, EduTech est entièrement responsive et fonctionne sur tous les appareils : smartphone, tablette et ordinateur.'],
            ['q' => 'Comment vérifier un certificat ?', 'a' => 'Chaque certificat possède un identifiant unique. Rendez-vous sur la page de vérification et entrez l\'identifiant pour confirmer son authenticité.'],
            ['q' => 'Comment devenir enseignant ?', 'a' => 'Créez un compte, puis contactez notre équipe via la page Contact en demandant à passer au statut d\'enseignant. Notre équipe examinera votre profil.'],
        ] as $i => $faq)
        <div class="card overflow-hidden">
            <button @click="open === {{ $i }} ? open = null : open = {{ $i }}"
                    class="w-full flex items-center justify-between p-5 text-left hover:bg-slate-50 transition-colors"
                    :aria-expanded="open === {{ $i }}">
                <span class="text-sm font-semibold text-slate-800 pr-4">{{ $faq['q'] }}</span>
                <svg class="h-5 w-5 text-slate-400 flex-shrink-0 transition-transform duration-200"
                     :class="{ 'rotate-180': open === {{ $i }} }"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="open === {{ $i }}"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="px-5 pb-5 border-t border-slate-50"
                 style="display:none;">
                <p class="text-sm text-slate-600 leading-relaxed pt-4">{{ $faq['a'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Contact CTA -->
    <div class="mt-10 card bg-indigo-50 border-indigo-100">
        <div class="card-body flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Vous n'avez pas trouvé votre réponse ?</h3>
                <p class="text-xs text-slate-500 mt-0.5">Notre équipe est là pour vous aider.</p>
            </div>
            <a href="{{ route('contact') }}"
               class="flex-shrink-0 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Nous contacter
            </a>
        </div>
    </div>

</div>
@endsection
