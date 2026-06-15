<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.statistics.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Statistiques du cours</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5 truncate max-w-xs">{{ $course->title }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- KPI -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach([
                    ['label' => 'Étudiants Inscrits', 'value' => $courseStats['total_students'],     'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50 dark:bg-indigo-900/30'],
                    ['label' => 'Actifs',              'value' => $courseStats['active_students'],    'color' => 'text-blue-600',    'bg' => 'bg-blue-50 dark:bg-blue-900/30'],
                    ['label' => 'Ont Terminé',         'value' => $courseStats['completed_students'], 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/30'],
                    ['label' => 'Progression Moy.',    'value' => $courseStats['average_progress'].'%','color' => 'text-amber-600',  'bg' => 'bg-amber-50 dark:bg-amber-900/30'],
                ] as $stat)
                    <div class="card p-5">
                        <div class="w-10 h-10 {{ $stat['bg'] }} rounded-xl flex items-center justify-center mb-3">
                            <svg class="h-5 w-5 {{ $stat['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Tableau étudiants -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">👨‍🎓 Progression des Étudiants</h3>
                    <span class="badge badge-info">{{ $studentsProgress->count() }} étudiants</span>
                </div>
                @if($studentsProgress->count() > 0)
                    <div class="table-container rounded-t-none">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th class="hidden sm:table-cell">Inscription</th>
                                    <th>Progression</th>
                                    <th class="hidden md:table-cell text-center">Leçons</th>
                                    <th class="hidden lg:table-cell text-center">Temps</th>
                                    <th class="hidden xl:table-cell">Dernière activité</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($studentsProgress as $student)
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $student['student']->avatar_url }}"
                                                     alt="{{ $student['student']->name }}"
                                                     class="h-9 w-9 rounded-full object-cover flex-shrink-0">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $student['student']->name }}</p>
                                                    <p class="text-xs text-slate-400">{{ $student['student']->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="hidden sm:table-cell text-slate-500 dark:text-slate-400">
                                            {{ $student['enrollment_date']->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <div class="w-24 bg-slate-100 dark:bg-slate-700 rounded-full h-2">
                                                    <div class="h-2 rounded-full {{ $student['progress_percentage'] >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}"
                                                         style="width: {{ $student['progress_percentage'] }}%"></div>
                                                </div>
                                                <span class="text-sm font-semibold {{ $student['progress_percentage'] >= 100 ? 'text-emerald-600' : 'text-indigo-600' }}">
                                                    {{ $student['progress_percentage'] }}%
                                                </span>
                                            </div>
                                        </td>
                                        <td class="hidden md:table-cell text-center">
                                            <span class="text-sm text-slate-700 dark:text-slate-300">{{ $student['completed_lessons'] }} / {{ $student['total_lessons'] }}</span>
                                        </td>
                                        <td class="hidden lg:table-cell text-center">
                                            <span class="text-sm text-slate-600 dark:text-slate-400">{{ gmdate('H:i', $student['time_spent']) }}</span>
                                        </td>
                                        <td class="hidden xl:table-cell">
                                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                                @if($student['last_activity'])
                                                    {{ $student['last_activity']->diffForHumans() }}
                                                @else
                                                    <span class="text-slate-300 dark:text-slate-600">Jamais</span>
                                                @endif
                                            </span>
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
                                <span class="text-2xl">👥</span>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun étudiant inscrit</p>
                            <p class="text-xs text-slate-400 mt-1">Les étudiants inscrits apparaîtront ici</p>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
