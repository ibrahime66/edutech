<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Résultats du Quiz
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Résultat Global -->
            <div class="bg-white shadow-sm rounded-lg p-8 mb-6">
                <div class="text-center mb-6">
                    <div class="text-6xl mb-4">
                        {{ $result->passed ? '🎉' : '😔' }}
                    </div>
                    <h3 class="text-3xl font-bold mb-2 {{ $result->passed ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($result->score, 1) }}%
                    </h3>
                    <p class="text-lg text-gray-600 mb-4">
                        @if($result->passed)
                            Félicitations ! Vous avez réussi ce quiz.
                        @else
                            Vous n'avez pas atteint le score minimum de {{ $result->quiz->passing_score }}%.
                        @endif
                    </p>
                    <div class="flex justify-center space-x-6 text-sm text-gray-600">
                        <div>
                            <span class="font-medium">Tentative:</span> #{{ $result->attempt_number }}
                        </div>
                        <div>
                            <span class="font-medium">Durée:</span> {{ $result->duration_formatted }}
                        </div>
                        <div>
                            <span class="font-medium">Date:</span> {{ $result->submitted_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-600 mb-1">Questions</p>
                        <p class="text-2xl font-bold text-blue-600">{{ count($answers) }}</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-600 mb-1">Correctes</p>
                        <p class="text-2xl font-bold text-green-600">
                            {{ collect($answers)->where('is_correct', true)->count() }}
                        </p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-600 mb-1">Incorrectes</p>
                        <p class="text-2xl font-bold text-red-600">
                            {{ collect($answers)->where('is_correct', false)->count() }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Détail des Réponses -->
            @if($result->quiz->show_correct_answers)
                <div class="space-y-4 mb-6">
                    @foreach($answers as $index => $answer)
                        <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 {{ $answer['is_correct'] ? 'border-green-500' : 'border-red-500' }}">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded mr-2">
                                            Question {{ $index + 1 }}
                                        </span>
                                        @if($answer['is_correct'])
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                ✓ Correct
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                ✗ Incorrect
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="text-lg font-medium text-gray-900 mb-3">
                                        {{ $answer['question_text'] }}
                                    </h4>
                                </div>
                                <div class="ml-4 text-sm text-gray-600">
                                    {{ $answer['points_earned'] }}/{{ $answer['points_possible'] }} pts
                                </div>
                            </div>
                            
                            <div class="space-y-2 mb-3">
                                <div class="p-3 bg-gray-50 rounded">
                                    <p class="text-xs text-gray-600 mb-1">Votre réponse:</p>
                                    <p class="text-gray-900 font-medium">
                                        {{ $answer['user_answer'] ?? 'Non répondu' }}
                                    </p>
                                </div>
                                
                                @if(!$answer['is_correct'])
                                    <div class="p-3 bg-green-50 rounded">
                                        <p class="text-xs text-gray-600 mb-1">Réponse correcte:</p>
                                        <p class="text-green-800 font-medium">
                                            {{ $answer['correct_answer'] }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                            
                            @if($answer['explanation'])
                                <div class="p-3 bg-blue-50 rounded mt-3">
                                    <p class="text-xs text-gray-600 mb-1">💡 Explication:</p>
                                    <p class="text-gray-700 text-sm">{{ $answer['explanation'] }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white shadow-sm rounded-lg p-6 text-center text-gray-600">
                    <p>L'enseignant a choisi de ne pas afficher les réponses correctes pour ce quiz.</p>
                </div>
            @endif
            
            <!-- Actions -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-center space-x-3">
                    <a href="{{ route('student.quizzes.show', $result->quiz) }}" 
                       class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium">
                        Retour au Quiz
                    </a>
                    <a href="{{ route('student.quizzes.history', $result->quiz) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Voir l'Historique
                    </a>
                    <a href="{{ route('student.courses.show', $result->quiz->course) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Retour au Cours
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
