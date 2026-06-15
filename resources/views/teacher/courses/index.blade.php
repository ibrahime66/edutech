<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mes Cours</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $courses->total() }} cours au total</p>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach([
                    ['label' => 'Total',       'value' => $stats['total'],        'color' => 'text-slate-900 dark:text-white',   'bg' => 'bg-slate-50 dark:bg-slate-700'],
                    ['label' => 'Publiés',      'value' => $stats['published'],    'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/20'],
                    ['label' => 'Brouillons',   'value' => $stats['draft'],        'color' => 'text-slate-600 dark:text-slate-300',   'bg' => 'bg-slate-50 dark:bg-slate-700'],
                    ['label' => 'En révision',  'value' => $stats['under_review'], 'color' => 'text-amber-600',   'bg' => 'bg-amber-50 dark:bg-amber-900/20'],
                    ['label' => 'Rejetés',      'value' => $stats['rejected'],     'color' => 'text-red-600',     'bg' => 'bg-red-50 dark:bg-red-900/20'],
                ] as $stat)
                    <div class="card p-4 text-center">
                        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Courses grid -->
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($courses as $course)
                        <div class="card group overflow-hidden hover:shadow-card-lg transition-all duration-200 hover:-translate-y-0.5">

                            <!-- Thumbnail -->
                            <div class="relative h-44 bg-slate-100 overflow-hidden">
                                @if($course->thumbnail)
                                    <img src="{{ $course->thumbnail_url }}"
                                         alt="{{ $course->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                @endif

                                <!-- Status badge -->
                                <div class="absolute top-3 right-3">
                                    <span class="badge
                                        @if($course->status === 'published')    badge-success
                                        @elseif($course->status === 'draft')    badge-neutral
                                        @elseif($course->status === 'under_review') badge-warning
                                        @else badge-danger @endif">
                                        @if($course->status === 'published')    Publié
                                        @elseif($course->status === 'draft')    Brouillon
                                        @elseif($course->status === 'under_review') En révision
                                        @else Rejeté @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-5">
                                <p class="text-xs font-medium text-indigo-600 mb-1.5">{{ $course->category->name }}</p>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 mb-2 leading-snug">{{ $course->title }}</h3>
                                <p class="text-xs text-slate-400 line-clamp-2 mb-4">{{ $course->description }}</p>

                                <!-- Meta -->
                                <div class="flex items-center gap-4 text-xs text-slate-400 mb-4">
                                    <span class="flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                        {{ $course->modules_count }} modules
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        {{ $course->enrollments_count }} inscrits
                                    </span>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <a href="{{ route('teacher.courses.show', $course) }}"
                                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-xs font-semibold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors"
                                       title="Voir les détails">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Voir
                                    </a>
                                    <a href="{{ route('teacher.courses.edit', $course) }}"
                                       class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Modifier
                                    </a>

                                    @if($course->status === 'draft')
                                        <form action="{{ route('teacher.courses.submit', $course) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 transition-colors">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Soumettre
                                            </button>
                                        </form>
                                        <form action="{{ route('teacher.courses.destroy', $course) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer définitivement ce cours ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors"
                                                    title="Supprimer">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                @if($course->status === 'rejected' && $course->rejection_reason)
                                    <div class="mt-3 flex items-start gap-2 p-3 bg-red-50 border border-red-100 rounded-xl">
                                        <svg class="h-4 w-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-xs text-red-700 leading-relaxed">{{ $course->rejection_reason }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4">{{ $courses->links() }}</div>

            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-indigo-50 mx-auto">
                            <svg class="h-8 w-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 mt-2">Aucun cours créé</p>
                        <p class="text-xs text-slate-400 mt-1">Commencez par créer votre premier cours</p>
                        <a href="{{ route('teacher.courses.create') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Créer mon premier cours
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
