<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Tableau de bord</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Bonjour, {{ Auth::user()->name }}</p>
            </div>
            <a href="{{ route('student.courses.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Explorer les cours
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <div class="card-hover p-6 animate-fade-in" style="animation-delay:0ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Mes inscriptions</p>
                            <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['total_enrollments'] }}</p>
                            <a href="{{ route('student.enrollments.index') }}"
                               class="text-xs text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium transition-colors mt-1.5 inline-flex items-center gap-1">
                                Voir tous
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-hover p-6 animate-fade-in" style="animation-delay:80ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">En cours</p>
                            <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['in_progress'] }}</p>
                            <p class="text-xs text-slate-400 mt-1.5">Cours actifs</p>
                        </div>
                    </div>
                </div>

                <div class="card-hover p-6 animate-fade-in" style="animation-delay:160ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Terminés</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['completed_courses'] }}</p>
                            <a href="{{ route('student.certificates.index') }}"
                               class="text-xs text-emerald-600 hover:text-emerald-800 font-medium transition-colors mt-1.5 inline-flex items-center gap-1">
                                Certificats
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- My enrolled courses -->
            @if($enrollments->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mes cours inscrits</h3>
                        </div>
                        <a href="{{ route('student.enrollments.index') }}"
                           class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                            Voir tous
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($enrollments as $enrollment)
                                <div class="group border border-slate-100 dark:border-slate-700 rounded-xl overflow-hidden hover:border-indigo-200 dark:hover:border-indigo-700 hover:shadow-card-md transition-all duration-200">
                                    <div class="p-4">
                                        <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 line-clamp-2 mb-2">
                                            {{ $enrollment->course->title }}
                                        </h4>
                                        <p class="text-xs text-slate-400 mb-3">
                                            Inscrit le {{ $enrollment->enrolled_at->format('d/m/Y') }}
                                        </p>

                                        {{-- Barre de progression --}}
                                        @php $pct = $enrollment->progress_percentage ?? 0; @endphp
                                        <div class="mb-3">
                                            <div class="flex justify-between text-xs mb-1">
                                                <span class="text-slate-500 dark:text-slate-400">Progression</span>
                                                <span class="font-semibold {{ $pct >= 100 ? 'text-emerald-600' : 'text-indigo-600' }}">{{ $pct }}%</span>
                                            </div>
                                            <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-1.5 overflow-hidden">
                                                <div class="h-1.5 rounded-full transition-all duration-500 {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}"
                                                     style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>

                                        @if($enrollment->completed_at)
                                            <span class="badge badge-success">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Terminé
                                            </span>
                                        @else
                                            <a href="{{ route('student.courses.show', $enrollment->course) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                                {{ $pct > 0 ? 'Continuer' : 'Commencer' }}
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Available Courses -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours disponibles</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Découvrez de nouveaux contenus</p>
                    </div>
                    <a href="{{ route('student.courses.index') }}"
                       class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                        Voir tout le catalogue
                    </a>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($available_courses as $course)
                            <div class="group border border-slate-100 dark:border-slate-700 rounded-xl overflow-hidden hover:border-indigo-200 dark:hover:border-indigo-700 hover:shadow-card-md transition-all duration-200">
                                <div class="h-36 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                    <img src="{{ $course->thumbnail_url }}"
                                         alt="{{ $course->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="badge badge-primary text-[10px]">{{ $course->category->name }}</span>
                                        <span class="badge badge-neutral text-[10px]">
                                            @if($course->level === 'beginner') Débutant
                                            @elseif($course->level === 'intermediate') Intermédiaire
                                            @else Avancé @endif
                                        </span>
                                    </div>
                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 line-clamp-2 mb-1">{{ $course->title }}</h4>
                                    <p class="text-xs text-slate-400 mb-3 flex items-center gap-1">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $course->teacher->name }}
                                    </p>
                                    <div class="flex items-center justify-between">
                                        @if($course->price > 0)
                                            <span class="text-sm font-bold text-indigo-600">{{ number_format($course->price, 0, ',', ' ') }} FCFA</span>
                                        @else
                                            <span class="badge badge-success text-[10px]">Gratuit</span>
                                        @endif
                                        <a href="{{ route('student.courses.show', $course) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-900 dark:bg-slate-600 text-white text-xs font-semibold rounded-lg hover:bg-slate-700 dark:hover:bg-slate-500 transition-colors">
                                            Voir
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
