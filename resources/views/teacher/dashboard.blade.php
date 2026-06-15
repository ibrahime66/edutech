<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Tableau de bord</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Bienvenue, {{ Auth::user()->name }}</p>
            </div>
            <a href="{{ route('teacher.courses.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Créer un cours
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- KPI Grid — 6 cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:0ms">
                    <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_courses'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Mes Cours</p>
                </div>

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:60ms">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-emerald-600">{{ $stats['published_courses'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Publiés</p>
                </div>

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:120ms">
                    <div class="w-10 h-10 bg-slate-100 dark:bg-slate-700 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-600 dark:text-slate-300">{{ $stats['draft_courses'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Brouillons</p>
                </div>

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:180ms">
                    <div class="w-10 h-10 bg-amber-50 dark:bg-amber-900/30 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-amber-600">{{ $stats['pending_courses'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">En révision</p>
                </div>

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:240ms">
                    <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['total_students'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Étudiants</p>
                </div>

                <div class="card p-4 text-center animate-fade-in" style="animation-delay:300ms">
                    <div class="w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-purple-600">{{ $stats['total_enrollments'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Inscriptions</p>
                </div>

            </div>

            <!-- Recent Courses + Recent Enrollments -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <!-- Recent Courses -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours récents</h3>
                        </div>
                        <a href="{{ route('teacher.courses.index') }}"
                           class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                            Voir tous
                        </a>
                    </div>
                    <div class="card-body">
                        @if($recentCourses->count() > 0)
                            <div class="space-y-2">
                                @foreach($recentCourses as $course)
                                    <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <div class="flex-shrink-0 w-9 h-9 bg-indigo-100 dark:bg-indigo-900/40 rounded-lg flex items-center justify-center">
                                            <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ Str::limit($course->title, 40) }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">
                                                {{ $course->modules_count }} modules •
                                                {{ $course->enrollments_count }} inscriptions
                                            </p>
                                            <div class="mt-1.5">
                                                <span class="badge
                                                    @if($course->status === 'published') badge-success
                                                    @elseif($course->status === 'draft') badge-neutral
                                                    @elseif($course->status === 'under_review') badge-warning
                                                    @else badge-danger @endif">
                                                    @if($course->status === 'published') Publié
                                                    @elseif($course->status === 'draft') Brouillon
                                                    @elseif($course->status === 'under_review') En révision
                                                    @else Rejeté @endif
                                                </span>
                                            </div>
                                        </div>
                                        <a href="{{ route('teacher.courses.edit', $course) }}"
                                           class="flex-shrink-0 p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-colors"
                                           aria-label="Modifier">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                                    <svg class="h-7 w-7 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Aucun cours créé</p>
                                <a href="{{ route('teacher.courses.create') }}"
                                   class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer mon premier cours
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Enrollments -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Inscriptions récentes</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($recentEnrollments->count() > 0)
                            <div class="space-y-2">
                                @foreach($recentEnrollments as $enrollment)
                                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <img src="{{ $enrollment->user->avatar_url }}"
                                             alt="{{ $enrollment->user->name }}"
                                             class="h-9 w-9 rounded-full object-cover flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $enrollment->user->name }}</p>
                                            <p class="text-xs text-slate-400 truncate">{{ Str::limit($enrollment->course->title, 32) }}</p>
                                        </div>
                                        <span class="text-xs text-slate-400 flex-shrink-0">{{ $enrollment->enrolled_at->diffForHumans() }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                                    <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Aucune inscription récente</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
