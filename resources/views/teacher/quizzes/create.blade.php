<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('teacher.quizzes.index') }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Créer un Quiz</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Configurez les paramètres de votre quiz</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <form action="{{ route('teacher.quizzes.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Cours & Module -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Association</h3>
                    </div>
                    <div class="card-body space-y-5">

                        <!-- Cours -->
                        <div>
                            <label for="course_id" class="form-label">
                                Cours <span class="text-red-500">*</span>
                            </label>
                            <select name="course_id" id="course_id" required
                                    class="form-select"
                                    onchange="loadModules(this.value)">
                                <option value="">Sélectionnez un cours</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course_id', $selectedCourseId ?? '') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Module -->
                        <div>
                            <label for="module_id" class="form-label">
                                Module <span class="text-xs text-slate-400 font-normal">(optionnel)</span>
                            </label>
                            <select name="module_id" id="module_id" class="form-select">
                                <option value="">Quiz général (non lié à un module)</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                                        {{ $module->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('module_id')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Infos générales -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Informations générales</h3>
                    </div>
                    <div class="card-body space-y-5">

                        <!-- Titre -->
                        <div>
                            <label for="title" class="form-label">
                                Titre du Quiz <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" required
                                   value="{{ old('title') }}"
                                   class="form-input"
                                   placeholder="Ex: Quiz Chapitre 1 – Introduction">
                            @error('title')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3"
                                      class="form-input resize-none"
                                      placeholder="Décrivez brièvement le contenu du quiz...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Paramètres -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Paramètres</h3>
                    </div>
                    <div class="card-body space-y-5">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            <!-- Score minimum -->
                            <div>
                                <label for="passing_score" class="form-label">
                                    Score Minimum (%) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="passing_score" id="passing_score" required
                                       value="{{ old('passing_score', 70) }}" min="0" max="100"
                                       class="form-input">
                                <p class="form-hint">Score requis pour réussir le quiz</p>
                                @error('passing_score')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Temps limite -->
                            <div>
                                <label for="time_limit_minutes" class="form-label">Temps Limite (minutes)</label>
                                <input type="number" name="time_limit_minutes" id="time_limit_minutes"
                                       value="{{ old('time_limit_minutes') }}" min="1"
                                       class="form-input"
                                       placeholder="Laissez vide pour illimité">
                                <p class="form-hint">Vide = temps illimité</p>
                                @error('time_limit_minutes')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Tentatives max -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                            <div>
                                <label for="max_attempts" class="form-label">
                                    Tentatives Max <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="max_attempts" id="max_attempts" required
                                       value="{{ old('max_attempts', 3) }}" min="1" max="10"
                                       class="form-input">
                                @error('max_attempts')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Mélanger questions -->
                            <div>
                                <label class="form-label">Mélanger Questions</label>
                                <div class="mt-1.5">
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="randomize" value="1"
                                               {{ old('randomize') ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500 dark:bg-slate-700">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Activer</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Afficher corrections -->
                            <div>
                                <label class="form-label">Afficher Corrections</label>
                                <div class="mt-1.5">
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="show_correct_answers" value="1" checked
                                               class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500 dark:bg-slate-700">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Activer</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Info box -->
                <div class="flex items-start gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        Après la création, vous pourrez ajouter des questions (choix multiples, vrai/faux, réponse courte) depuis la page d'édition du quiz.
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 py-2">
                    <a href="{{ route('teacher.quizzes.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Créer le Quiz
                    </button>
                </div>

            </form>

        </div>
    </div>

    @push('scripts')
    <script>
        function loadModules(courseId) {
            const moduleSelect = document.getElementById('module_id');
            moduleSelect.innerHTML = '<option value="">Chargement...</option>';

            if (!courseId) {
                moduleSelect.innerHTML = '<option value="">Quiz général (non lié à un module)</option>';
                return;
            }

            fetch(`/teacher/courses/${courseId}/modules`)
                .then(r => r.json())
                .then(modules => {
                    moduleSelect.innerHTML = '<option value="">Quiz général (non lié à un module)</option>';
                    modules.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.title;
                        moduleSelect.appendChild(opt);
                    });
                })
                .catch(() => {
                    moduleSelect.innerHTML = '<option value="">Erreur lors du chargement</option>';
                });
        }
    </script>
    @endpush
</x-app-layout>
