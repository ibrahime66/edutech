<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.courses.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Historique des Cours</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Tous les cours de la plateforme</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Filtres -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-[180px]">
                            <label for="status" class="form-label">Statut</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Publiés</option>
                                <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Rejetés</option>
                                <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Brouillons</option>
                                <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>En attente</option>
                            </select>
                        </div>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            Filtrer
                        </button>
                        <a href="{{ route('admin.courses.history') }}"
                           class="inline-flex items-center px-3 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-400 text-sm rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                           title="Réinitialiser">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </a>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card">
                @if($courses->count() > 0)
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Cours</th>
                                    <th>Enseignant</th>
                                    <th class="hidden md:table-cell">Catégorie</th>
                                    <th>Statut</th>
                                    <th class="hidden lg:table-cell">Date</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $course)
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $course->thumbnail_url }}"
                                                     alt="{{ $course->title }}"
                                                     class="w-14 h-9 object-cover rounded-lg flex-shrink-0 bg-slate-100 dark:bg-slate-700">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ Str::limit($course->title, 45) }}</p>
                                                    <p class="text-xs text-slate-400">{{ $course->modules->count() }} modules · {{ $course->modules->sum(fn($m) => $m->lessons->count()) }} leçons</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-slate-700 dark:text-slate-300">{{ $course->teacher->name }}</td>
                                        <td class="hidden md:table-cell text-slate-500 dark:text-slate-400">{{ $course->category->icon }} {{ $course->category->name }}</td>
                                        <td>
                                            <span class="badge
                                                @if($course->status === 'published') badge-success
                                                @elseif($course->status === 'rejected') badge-danger
                                                @elseif($course->status === 'under_review') badge-warning
                                                @else badge-neutral @endif">
                                                @if($course->status === 'published') Publié
                                                @elseif($course->status === 'rejected') Rejeté
                                                @elseif($course->status === 'under_review') En attente
                                                @else Brouillon @endif
                                            </span>
                                        </td>
                                        <td class="hidden lg:table-cell text-slate-500 dark:text-slate-400">{{ $course->updated_at->format('d/m/Y') }}</td>
                                        <td class="text-right">
                                            @if($course->status === 'under_review')
                                                <a href="{{ route('admin.courses.review', $course) }}"
                                                   class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                                                    Examiner →
                                                </a>
                                            @else
                                                <span class="text-slate-300 dark:text-slate-600">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                        {{ $courses->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                            <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Aucun cours trouvé</p>
                        <p class="text-xs text-slate-400 mt-1">Essayez de modifier les filtres</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
