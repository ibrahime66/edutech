<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📝 {{ $quiz->title }}
            </h2>
            @if($quiz->time_limit_minutes)
                <div id="timer" class="bg-red-100 text-red-800 px-4 py-2 rounded-lg font-bold">
                    ⏱️ <span id="time-remaining"></span>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <form id="quiz-form" action="{{ route('student.quizzes.submit', $quiz) }}" method="POST">
                @csrf
                
                <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                    <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                        <p class="text-yellow-800 text-sm">
                            <strong>Important:</strong> Vos réponses sont sauvegardées automatiquement toutes les 30 secondes.
                            @if($quiz->time_limit_minutes)
                                Vous avez <strong>{{ $quiz->time_limit_minutes }} minutes</strong> pour compléter ce quiz.
                            @endif
                        </p>
                    </div>
                </div>
                
                @foreach($questions as $index => $question)
                    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                        <div class="flex items-start mb-4">
                            <span class="flex-shrink-0 bg-indigo-100 text-indigo-800 text-sm font-medium px-3 py-1 rounded-full mr-3">
                                Question {{ $index + 1 }}/{{ $questions->count() }}
                            </span>
                            <span class="text-xs text-gray-500 mt-1">
                                {{ $question->points }} point(s)
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            {{ $question->question_text }}
                        </h3>
                        
                        @if($question->question_type === 'multiple_choice')
                            <div class="space-y-3">
                                @foreach($question->options as $optIndex => $option)
                                    <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                        <input type="radio" 
                                               name="answers[{{ $question->id }}]" 
                                               value="{{ $optIndex }}"
                                               {{ isset($savedAnswers[$question->id]) && $savedAnswers[$question->id] == $optIndex ? 'checked' : '' }}
                                               class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500">
                                        <span class="ml-3 text-gray-700">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($question->question_type === 'true_false')
                            <div class="space-y-3">
                                @foreach($question->options as $optIndex => $option)
                                    <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition">
                                        <input type="radio" 
                                               name="answers[{{ $question->id }}]" 
                                               value="{{ $optIndex }}"
                                               {{ isset($savedAnswers[$question->id]) && $savedAnswers[$question->id] == $optIndex ? 'checked' : '' }}
                                               class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500">
                                        <span class="ml-3 text-gray-700 font-medium">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($question->question_type === 'short_answer')
                            <textarea name="answers[{{ $question->id }}]" 
                                      rows="3"
                                      class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Écrivez votre réponse ici...">{{ $savedAnswers[$question->id] ?? '' }}</textarea>
                        @endif
                    </div>
                @endforeach
                
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-600">
                            <span id="autosave-status" class="text-green-600">✓ Sauvegarde automatique active</span>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('student.quizzes.show', $quiz) }}" 
                               class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
                               onclick="return confirm('Êtes-vous sûr de vouloir quitter ? Vos réponses seront perdues.')">
                                Annuler
                            </a>
                            <button type="submit" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir soumettre ce quiz ? Cette action est irréversible.')"
                                    class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                                ✓ Soumettre le Quiz
                            </button>
                        </div>
                    </div>
                </div>
                
            </form>
            
        </div>
    </div>
    
    @push('scripts')
    <script>
        // Timer
        @if($quiz->time_limit_minutes)
            let timeRemaining = {{ $quiz->time_limit_minutes * 60 }}; // En secondes
            
            function updateTimer() {
                const minutes = Math.floor(timeRemaining / 60);
                const seconds = timeRemaining % 60;
                document.getElementById('time-remaining').textContent = 
                    `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeRemaining <= 0) {
                    alert('Temps écoulé ! Le quiz va être soumis automatiquement.');
                    document.getElementById('quiz-form').submit();
                } else if (timeRemaining <= 60) {
                    document.getElementById('timer').classList.remove('bg-red-100', 'text-red-800');
                    document.getElementById('timer').classList.add('bg-red-600', 'text-white', 'animate-pulse');
                }
                
                timeRemaining--;
            }
            
            updateTimer();
            setInterval(updateTimer, 1000);
        @endif
        
        // Autosave
        let autosaveInterval = setInterval(autosave, 30000); // Toutes les 30 secondes
        
        function autosave() {
            const formData = new FormData(document.getElementById('quiz-form'));
            const answers = {};
            
            for (let [key, value] of formData.entries()) {
                if (key.startsWith('answers[')) {
                    const questionId = key.match(/\d+/)[0];
                    answers[questionId] = value;
                }
            }
            
            fetch('{{ route("student.quizzes.autosave", $quiz) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ answers: answers })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('autosave-status').textContent = '✓ Sauvegardé ' + new Date().toLocaleTimeString();
            })
            .catch(error => {
                console.error('Autosave error:', error);
                document.getElementById('autosave-status').textContent = '✗ Erreur sauvegarde';
            });
        }
        
        // Confirmation avant de quitter
        window.addEventListener('beforeunload', function (e) {
            e.preventDefault();
            e.returnValue = '';
        });
        
        // Supprimer la confirmation lors de la soumission
        document.getElementById('quiz-form').addEventListener('submit', function() {
            window.removeEventListener('beforeunload', null);
            clearInterval(autosaveInterval);
        });
    </script>
    @endpush
</x-app-layout>
