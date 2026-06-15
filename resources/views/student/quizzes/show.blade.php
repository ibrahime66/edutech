<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📝 {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-sm rounded-lg p-8 mb-6">
                
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $quiz->title }}</h3>
                    <p class="text-gray-600">{{ $quiz->course->title }}</p>
                    @if($quiz->module)
                        <p class="text-sm text-gray-500">Module: {{ $quiz->module->title }}</p>
                    @endif
                </div>
                
                @if($quiz->description)
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <p class="text-gray-700">{{ $quiz->description }}</p>
                    </div>
                @endif
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Questions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $quiz->questions->count() }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Points Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $quiz->total_points }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Score Minimum</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $quiz->passing_score }}%</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Temps Limite</p>
                        <p class="text-lg font-bold text-gray-900">
                            {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' min' : 'Illimité' }}
                        </p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Tentatives Restantes</p>
                        <p class="text-2xl font-bold {{ $remainingAttempts > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $remainingAttempts }}
                        </p>
                    </div>
                    @if($bestScore)
                        <div class="p-4 bg-yellow-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-1">Meilleur Score</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ number_format($bestScore, 1) }}%</p>
                        </div>
                    @endif
                </div>
                
                @if($hasPassed)
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg">
                        <p class="text-green-800 font-medium">
                            ✓ Vous avez réussi ce quiz avec un score de {{ number_format($bestScore, 1) }}%
                        </p>
                    </div>
                @endif
                
                <div class="flex space-x-3">
                    @if($canAttempt)
                        <a href="{{ route('student.quizzes.start', $quiz) }}" 
                           class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-lg font-medium">
                            🚀 {{ $attempts->count() > 0 ? 'Nouvelle Tentative' : 'Commencer le Quiz' }}
                        </a>
                    @else
                        <div class="flex-1 bg-gray-300 text-gray-600 text-center py-3 rounded-lg font-medium cursor-not-allowed">
                            Tentatives épuisées
                        </div>
                    @endif
                    
                    <a href="{{ route('student.courses.show', $quiz->course) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        ← Retour au cours
                    </a>
                </div>
                
            </div>
            
            <!-- Historique des tentatives -->
            @if($attempts->count() > 0)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Historique des Tentatives</h3>
                        <a href="{{ route('student.quizzes.history', $quiz) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                            Voir tout →
                        </a>
                    </div>
                    
                    <div class="space-y-3">
                        @foreach($attempts->take(3) as $attempt)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:shadow-md transition">
                                <div class="flex items-center space-x-4">
                                    <div class="text-center">
                                        <p class="text-xs text-gray-500">Tentative</p>
                                        <p class="text-lg font-bold text-gray-900">#{{ $attempt->attempt_number }}</p>
                                    </div>
                                    <div>
                                        <p class="text-2xl font-bold {{ $attempt->passed ? 'text-green-600' : 'text-red-600' }}">
                                            {{ number_format($attempt->score, 1) }}%
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $attempt->submitted_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    @if($attempt->passed)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            ✓ Réussi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            ✗ Échoué
                                        </span>
                                    @endif
                                    <a href="{{ route('student.quizzes.result', $attempt) }}" 
                                       class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                        Voir Résultats →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
