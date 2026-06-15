<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Validation des Cours</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Examiner et valider les cours soumis</p>
            </div>
            <a href="{{ route('admin.courses.history') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Historique
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="card-hover p-6 animate-fade-in" style="animation-delay:0ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-amber-50 dark:bg-amber-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">En attente</p>
                            <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-hover p-6 animate-fade-in" style="animation-delay:80ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Approuvés aujourd'hui</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['approved_today'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-hover p-6 animate-fade-in" style="animation-delay:160ms">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 bg-red-50 dark:bg-red-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Rejetés aujourd'hui</p>
                            <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['rejected_today'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des cours -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours en attente de validation</h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $stats['pending'] }} cours à examiner</p>
                    </div>
                </div>
                <div class="card-body">
                    @if($pendingCourses->count() > 0)
                        <div class="space-y-4">
                            @foreach($pendingCourses as $course)
                                <div class="flex items-start gap-4 p-4 border border-slate-100 dark:border-slate-700 rounded-xl hover:border-amber-200 dark:hover:border-amber-700 hover:bg-amber-50/30 dark:hover:bg-amber-900/10 transition-all duration-200">

                                    <!-- Thumbnail -->
                                    <div class="flex-shrink-0 w-28 h-18 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700">
                                        <img src="{{ $course->thumbnail_url }}"
                                             alt="{{ $course->title }}"
                                             class="w-28 h-20 object-cover">
                                    </div>

                                    <!-- Infos -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <div>
                                                <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $course->title }}</h4>
                                                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                    <span>👨‍🏫 {{ $course->teacher->name }}</span>
                                                    <span>·</span>
                                                    <span>{{ $course->category->icon }} {{ $course->category->name }}</span>
                                                    <span>·</span>
                                                    <span>{{ $course->modules->count() }} modules</span>
                                                    <span>·</span>
                                                    <span>{{ $course->modules->sum(fn($m) => $m->lessons->count()) }} leçons</span>
                                                </div>
                                            </div>
                                            <span class="badge badge-warning flex-shrink-0">En attente</span>
                                        </div>

                                        <p class="text-xs text-slate-600 dark:text-slate-400 mb-3 line-clamp-2">
                                            {{ Str::limit($course->description, 150) }}
                                        </p>

                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-400">
                                                Soumis {{ $course->updated_at->diffForHumans() }}
                                            </span>
                                            <a href="{{ route('admin.courses.review', $course) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Examiner
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $pendingCourses->links() }}</div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon bg-emerald-50 dark:bg-emerald-900/30 mx-auto">
                                <svg class="h-7 w-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Aucun cours en attente</p>
                            <p class="text-xs text-slate-400 mt-1">Tous les cours soumis ont été traités</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
