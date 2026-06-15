<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mes Quiz</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $quizzes->total() }} quiz au total</p>
            </div>
            <a href="{{ route('teacher.quizzes.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Créer un quiz
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($quizzes->count() > 0)
                <div class="card">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Quiz</th>
                                    <th>Cours</th>
                                    <th class="text-center">Questions</th>
                                    <th class="text-center">Tentatives</th>
                                    <th class="text-center">Score Min.</th>
                                    <th class="text-center hidden md:table-cell">Temps limite</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quizzes as $quiz)
                                    <tr>
                                        <td>
                                            <div>
                                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $quiz->title }}</p>
                                                @if($quiz->module)
                                                    <p class="text-xs text-slate-400 mt-0.5">Module : {{ $quiz->module->title }}</p>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-sm text-slate-700 dark:text-slate-300">{{ $quiz->course->title }}</p>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">{{ $quiz->questions_count }} questions</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $quiz->results_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $quiz->passing_score }}%</span>
                                        </td>
                                        <td class="text-center hidden md:table-cell">
                                            <span class="text-sm text-slate-600 dark:text-slate-400">
                                                {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' min' : 'Illimité' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('teacher.quizzes.show', $quiz) }}"
                                                   class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                                                   title="Voir">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>
                                                <a href="{{ route('teacher.quizzes.edit', $quiz) }}"
                                                   class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-colors"
                                                   title="Éditer">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('teacher.quizzes.destroy', $quiz) }}" method="POST"
                                                      class="inline" onsubmit="return confirm('Supprimer ce quiz ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors"
                                                            title="Supprimer">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                        {{ $quizzes->links() }}
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                            <svg class="h-8 w-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun quiz créé</p>
                        <p class="text-xs text-slate-400 mt-1">Créez votre premier quiz pour évaluer vos étudiants</p>
                        <a href="{{ route('teacher.quizzes.create') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Créer un quiz
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
