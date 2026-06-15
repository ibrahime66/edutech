<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.quizzes.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Statistiques</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $quiz->title }}</p>
                </div>
            </div>
            <a href="{{ route('teacher.quizzes.edit', $quiz) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Éditer le quiz
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- KPI -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach([
                    ['label' => 'Tentatives',    'value' => $stats['total_attempts'],                       'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50 dark:bg-indigo-900/30'],
                    ['label' => 'Réussites',     'value' => $stats['passed_attempts'],                      'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/30'],
                    ['label' => 'Échecs',        'value' => $stats['failed_attempts'],                      'color' => 'text-red-600',     'bg' => 'bg-red-50 dark:bg-red-900/30'],
                    ['label' => 'Score Moyen',   'value' => number_format($stats['average_score'] ?? 0, 1).'%', 'color' => 'text-blue-600',   'bg' => 'bg-blue-50 dark:bg-blue-900/30'],
                    ['label' => 'Meilleur',      'value' => number_format($stats['best_score'] ?? 0, 1).'%',   'color' => 'text-amber-600',  'bg' => 'bg-amber-50 dark:bg-amber-900/30'],
                    ['label' => 'Pire',          'value' => number_format($stats['worst_score'] ?? 0, 1).'%',  'color' => 'text-slate-600 dark:text-slate-300', 'bg' => 'bg-slate-100 dark:bg-slate-700'],
                ] as $stat)
                    <div class="card p-4 text-center">
                        <div class="w-9 h-9 {{ $stat['bg'] }} rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="h-4 w-4 {{ $stat['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <p class="text-xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Infos du quiz -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Informations du Quiz</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                        @foreach([
                            ['label' => 'Cours',           'value' => $quiz->course->title],
                            ['label' => 'Module',          'value' => $quiz->module?->title ?? '—'],
                            ['label' => 'Questions',       'value' => $quiz->questions->count()],
                            ['label' => 'Points Total',    'value' => $quiz->total_points],
                            ['label' => 'Score Minimum',   'value' => $quiz->passing_score . '%'],
                            ['label' => 'Temps Limite',    'value' => $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' min' : 'Illimité'],
                            ['label' => 'Tentatives Max',  'value' => $quiz->max_attempts],
                        ] as $info)
                            <div class="p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                <p class="text-xs text-slate-400 mb-1">{{ $info['label'] }}</p>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $info['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Historique des tentatives -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Historique des Tentatives</h3>
                    <span class="badge badge-info">{{ $quiz->results->count() }} tentatives</span>
                </div>
                @if($quiz->results->count() > 0)
                    <div class="table-container rounded-t-none">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th class="text-center">Tentative</th>
                                    <th class="text-center">Score</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center hidden md:table-cell">Durée</th>
                                    <th class="hidden lg:table-cell">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quiz->results as $result)
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $result->user->avatar_url }}"
                                                     alt="{{ $result->user->name }}"
                                                     class="h-8 w-8 rounded-full object-cover flex-shrink-0">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $result->user->name }}</p>
                                                    <p class="text-xs text-slate-400">{{ $result->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">#{{ $result->attempt_number }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-lg font-bold {{ $result->passed ? 'text-emerald-600' : 'text-red-600' }}">
                                                {{ number_format($result->score, 1) }}%
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if($result->passed)
                                                <span class="badge badge-success">✓ Réussi</span>
                                            @else
                                                <span class="badge badge-danger">✗ Échoué</span>
                                            @endif
                                        </td>
                                        <td class="text-center hidden md:table-cell">
                                            <span class="text-sm text-slate-600 dark:text-slate-400">{{ $result->duration_formatted }}</span>
                                        </td>
                                        <td class="hidden lg:table-cell text-slate-500 dark:text-slate-400">
                                            {{ $result->submitted_at->format('d/m/Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body">
                        <div class="empty-state py-10">
                            <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                                <span class="text-2xl">📊</span>
                            </div>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Aucune tentative pour le moment</p>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
