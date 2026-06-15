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
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Éditer le Quiz</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5 truncate max-w-xs">{{ $quiz->title }}</p>
                </div>
            </div>
            <a href="{{ route('teacher.quizzes.show', $quiz) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Statistiques
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- COLONNE PRINCIPALE : Questions -->
                <div class="lg:col-span-2 space-y-5">

                    <!-- Card questions -->
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                    Questions
                                    <span class="ml-1 badge badge-info">{{ $quiz->questions->count() }}</span>
                                </h3>
                            </div>
                            <button onclick="document.getElementById('add-question-form').classList.toggle('hidden')"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Ajouter une question
                            </button>
                        </div>

                        <!-- Formulaire ajout question -->
                        <div id="add-question-form" class="hidden border-b border-slate-100 dark:border-slate-700">
                            <div class="p-5 bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-800">
                                <form action="{{ route('teacher.quizzes.questions.store', $quiz) }}" method="POST"
                                      class="space-y-4">
                                    @csrf

                                    <!-- Type -->
                                    <div>
                                        <label class="form-label">
                                            Type de Question <span class="text-red-500">*</span>
                                        </label>
                                        <select name="question_type" id="question_type" required
                                                onchange="toggleOptions()"
                                                class="form-select">
                                            <option value="multiple_choice">Choix Multiple (QCM)</option>
                                            <option value="true_false">Vrai / Faux</option>
                                            <option value="short_answer">Réponse Courte</option>
                                        </select>
                                    </div>

                                    <!-- Question text -->
                                    <div>
                                        <label class="form-label">
                                            Question <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="question_text" required rows="3"
                                                  class="form-input resize-none"
                                                  placeholder="Posez votre question..."></textarea>
                                    </div>

                                    <!-- Options -->
                                    <div id="options-container">
                                        <label class="form-label">
                                            Options <span class="text-red-500">*</span>
                                        </label>
                                        <div class="space-y-2" id="options-list">
                                            <input type="text" name="options[]" placeholder="Option 1" class="form-input">
                                            <input type="text" name="options[]" placeholder="Option 2" class="form-input">
                                            <input type="text" name="options[]" placeholder="Option 3" class="form-input">
                                            <input type="text" name="options[]" placeholder="Option 4" class="form-input">
                                        </div>
                                        <button type="button" onclick="addOption()"
                                                class="mt-2 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                                            + Ajouter une option
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <!-- Réponse correcte -->
                                        <div>
                                            <label class="form-label">
                                                Réponse Correcte <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="correct_answer" required
                                                   class="form-input"
                                                   placeholder="Index (0,1,2…), Vrai, ou texte exact">
                                            <p class="form-hint">Pour QCM : index de l'option (commence à 0)</p>
                                        </div>
                                        <!-- Points -->
                                        <div>
                                            <label class="form-label">
                                                Points <span class="text-red-500">*</span>
                                            </label>
                                            <input type="number" name="points" value="1" min="1" max="100" required
                                                   class="form-input">
                                        </div>
                                    </div>

                                    <!-- Explication -->
                                    <div>
                                        <label class="form-label">
                                            Explication <span class="text-xs text-slate-400 font-normal">(optionnel)</span>
                                        </label>
                                        <textarea name="explanation" rows="2"
                                                  class="form-input resize-none"
                                                  placeholder="Explication de la réponse correcte..."></textarea>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Ajouter la question
                                        </button>
                                        <button type="button"
                                                onclick="document.getElementById('add-question-form').classList.add('hidden')"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                            Annuler
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Liste des questions -->
                        <div class="card-body">
                            @if($quiz->questions->count() > 0)
                                <div class="space-y-3">
                                    @foreach($quiz->questions as $index => $question)
                                        <div class="border border-slate-100 dark:border-slate-700 rounded-xl p-4 hover:border-slate-200 dark:hover:border-slate-600 transition-colors">
                                            <div class="flex items-start justify-between gap-3 mb-2">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                                        <span class="badge badge-primary">Question {{ $index + 1 }}</span>
                                                        <span class="badge badge-neutral text-[10px]">
                                                            {{ $question->question_type === 'multiple_choice' ? 'QCM' : ($question->question_type === 'true_false' ? 'Vrai/Faux' : 'Réponse courte') }}
                                                        </span>
                                                        <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                                                            {{ $question->points }} pt(s)
                                                        </span>
                                                    </div>
                                                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100">
                                                        {{ $question->question_text }}
                                                    </p>
                                                </div>
                                                <form action="{{ route('teacher.quizzes.questions.destroy', [$quiz, $question]) }}"
                                                      method="POST" class="inline flex-shrink-0"
                                                      onsubmit="return confirm('Supprimer cette question ?')">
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

                                            @if($question->options)
                                                <div class="mt-2 pl-3 space-y-1">
                                                    @foreach($question->options as $optIndex => $option)
                                                        <div class="text-xs flex items-center gap-2
                                                            {{ $optIndex == $question->correct_answer
                                                                ? 'text-emerald-600 dark:text-emerald-400 font-semibold'
                                                                : 'text-slate-500 dark:text-slate-400' }}">
                                                            <span>{{ $optIndex == $question->correct_answer ? '✓' : '○' }}</span>
                                                            <span>{{ $option }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="mt-2 pl-3 text-xs text-emerald-600 dark:text-emerald-400 font-medium">
                                                    ✓ Réponse : {{ $question->correct_answer }}
                                                </div>
                                            @endif

                                            @if($question->explanation)
                                                <div class="mt-2 pl-3 text-xs text-slate-400 dark:text-slate-500 italic">
                                                    💡 {{ $question->explanation }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state py-10">
                                    <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                                        <span class="text-2xl">❓</span>
                                    </div>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                                        Aucune question. Cliquez sur "Ajouter une question" pour commencer.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- SIDEBAR : Configuration -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Config card sticky -->
                    <div class="card lg:sticky lg:top-6">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Configuration</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('teacher.quizzes.update', $quiz) }}" method="POST"
                                  class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="form-label">Titre</label>
                                    <input type="text" name="title"
                                           value="{{ old('title', $quiz->title) }}" required
                                           class="form-input">
                                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label class="form-label">Description</label>
                                    <textarea name="description" rows="3"
                                              class="form-input resize-none">{{ old('description', $quiz->description) }}</textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="form-label">Score Min. (%)</label>
                                        <input type="number" name="passing_score"
                                               value="{{ old('passing_score', $quiz->passing_score) }}"
                                               min="0" max="100" required class="form-input">
                                        @error('passing_score')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="form-label">Tentatives Max</label>
                                        <input type="number" name="max_attempts"
                                               value="{{ old('max_attempts', $quiz->max_attempts) }}"
                                               min="1" max="10" required class="form-input">
                                        @error('max_attempts')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="form-label">Temps Limite (min)</label>
                                    <input type="number" name="time_limit_minutes"
                                           value="{{ old('time_limit_minutes', $quiz->time_limit_minutes) }}"
                                           min="1" placeholder="Illimité" class="form-input">
                                </div>

                                <div class="space-y-2.5 pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="randomize" value="1"
                                               {{ $quiz->randomize ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500 dark:bg-slate-700">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Mélanger les questions</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="show_correct_answers" value="1"
                                               {{ $quiz->show_correct_answers ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500 dark:bg-slate-700">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Afficher les corrections</span>
                                    </label>
                                </div>

                                <input type="hidden" name="course_id" value="{{ $quiz->course_id }}">
                                <input type="hidden" name="module_id" value="{{ $quiz->module_id }}">

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-sm mt-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Sauvegarder
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Statistiques mini -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Statistiques</h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3 text-sm">
                                @foreach([
                                    ['label' => 'Questions',     'value' => $quiz->questions->count()],
                                    ['label' => 'Points Total',  'value' => $quiz->questions->sum('points')],
                                ] as $stat)
                                    <div class="flex items-center justify-between py-2 border-b border-slate-50 dark:border-slate-700/50 last:border-0">
                                        <span class="text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</span>
                                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $stat['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Input class helper — respecte le dark mode via form-input CSS
        const INPUT_CLS = 'form-input';

        function toggleOptions() {
            const questionType = document.getElementById('question_type').value;
            const optionsContainer = document.getElementById('options-container');
            const optionsList = document.getElementById('options-list');

            if (questionType === 'true_false') {
                optionsList.innerHTML = `
                    <input type="text" name="options[]" value="Vrai" readonly class="${INPUT_CLS} opacity-70 cursor-not-allowed">
                    <input type="text" name="options[]" value="Faux" readonly class="${INPUT_CLS} opacity-70 cursor-not-allowed">
                `;
                optionsContainer.style.display = 'block';
            } else if (questionType === 'multiple_choice') {
                optionsList.innerHTML = `
                    <input type="text" name="options[]" placeholder="Option 1" class="${INPUT_CLS}">
                    <input type="text" name="options[]" placeholder="Option 2" class="${INPUT_CLS}">
                    <input type="text" name="options[]" placeholder="Option 3" class="${INPUT_CLS}">
                    <input type="text" name="options[]" placeholder="Option 4" class="${INPUT_CLS}">
                `;
                optionsContainer.style.display = 'block';
            } else {
                optionsContainer.style.display = 'none';
            }
        }

        function addOption() {
            const optionsList = document.getElementById('options-list');
            const count = optionsList.querySelectorAll('input').length + 1;
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options[]';
            input.placeholder = `Option ${count}`;
            input.className = INPUT_CLS;
            optionsList.appendChild(input);
        }
    </script>
    @endpush
</x-app-layout>
