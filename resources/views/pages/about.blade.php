@extends('layouts.app')

@section('title', 'À propos — EduTech')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 animate-fade-in">

    <!-- Hero -->
    <div class="text-center mb-16">
        <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-card-md">
            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">À propos d'EduTech</h1>
        <p class="text-lg text-slate-500 max-w-2xl mx-auto leading-relaxed">
            EduTech est une plateforme d'apprentissage en ligne conçue pour démocratiser l'accès à l'éducation de qualité en Afrique.
        </p>
    </div>

    <!-- Mission -->
    <div class="card mb-8">
        <div class="card-body">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Notre mission</h2>
                    <p class="text-slate-600 leading-relaxed">
                        Rendre l'éducation de qualité accessible à tous les africains, quelle que soit leur situation géographique ou économique.
                        Nous croyons que chaque personne mérite d'apprendre, de progresser et d'obtenir des certifications reconnues.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Values grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        @foreach([
            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'bg' => 'bg-emerald-50', 'color' => 'text-emerald-600', 'title' => 'Qualité', 'desc' => 'Des cours validés par notre équipe pédagogique.'],
            ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064', 'bg' => 'bg-blue-50', 'color' => 'text-blue-600', 'title' => 'Accessibilité', 'desc' => 'Optimisé pour les connexions lentes et tous les appareils.'],
            ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'bg' => 'bg-purple-50', 'color' => 'text-purple-600', 'title' => 'Communauté', 'desc' => 'Une communauté active d\'apprenants et d\'enseignants.'],
        ] as $v)
        <div class="card p-5 text-center">
            <div class="w-11 h-11 {{ $v['bg'] }} rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="h-5 w-5 {{ $v['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $v['icon'] }}"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mb-1">{{ $v['title'] }}</h3>
            <p class="text-xs text-slate-500 leading-relaxed">{{ $v['desc'] }}</p>
        </div>
        @endforeach
    </div>

    <!-- Team -->
    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800">L'équipe</h3>
        </div>
        <div class="card-body">
            <p class="text-slate-600 leading-relaxed mb-4">
                EduTech est développé par <strong>TechNova Solutions</strong>, une équipe passionnée de développeurs, designers et experts pédagogiques basés en Afrique.
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach(['Laravel', 'Tailwind CSS', 'Alpine.js', 'Chart.js', 'dompdf'] as $tech)
                <span class="badge badge-primary">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
