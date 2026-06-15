<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📜 Historique: {{ $quiz->title }}
            </h2>
            <a href="{{ route('student.quizzes.show', $quiz) }}" class="text-gray-600 hover:text-gray-900">
                ← Retour au Quiz
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Statistiques Globales -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Tentatives</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_attempts'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Réussites</p>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['passed_attempts'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Meilleur Score</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['best_score'] ?? 0, 1) }}%</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Score Moyen</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ number_format($stats['average_score'] ?? 0, 1) }}%</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Liste des Tentatives -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Toutes les Tentatives</h3>
                
                @if($attempts->count() > 0)
                    <div class="space-y-4 mb-6">
                        @foreach($attempts as $attempt)
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="bg-gray-100 rounded-lg p-3 text-center">
                                            <p class="text-xs text-gray-600">Tentative</p>
                                            <p class="text-xl font-bold text-gray-900">#{{ $attempt->attempt_number }}</p>
                                        </div>
                                        <div>
                                            <p class="text-3xl font-bold {{ $attempt->passed ? 'text-green-600' : 'text-red-600' }}">
                                                {{ number_format($attempt->score, 1) }}%
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $attempt->submitted_at->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="text-right">
                                            @if($attempt->passed)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    ✓ Réussi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                                    ✗ Échoué
                                                </span>
                                            @endif
                                            <p class="text-xs text-gray-500 mt-1">
                                                Durée: {{ $attempt->duration_formatted }}
                                            </p>
                                        </div>
                                        <a href="{{ route('student.quizzes.result', $attempt) }}" 
                                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                            Voir Détails →
                                        </a>
                                    </div>
                                </div>
                                
                                @php
                                    $details = json_decode($attempt->answers, true);
                                    $correct = collect($details)->where('is_correct', true)->count();
                                    $total = count($details);
                                @endphp
                                
                                <div class="pt-4 border-t border-gray-200">
                                    <div class="flex items-center space-x-6 text-sm text-gray-600">
                                        <div>
                                            <span class="font-medium">Réponses correctes:</span> 
                                            <span class="text-green-600 font-bold">{{ $correct }}/{{ $total }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Points obtenus:</span> 
                                            <span class="text-gray-900 font-bold">
                                                {{ collect($details)->sum('points_earned') }}/{{ collect($details)->sum('points_possible') }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Progression:</span> 
                                            <span class="text-gray-900 font-bold">{{ $total > 0 ? number_format(($correct/$total)*100, 0) : 0 }}%</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Barre de progression -->
                                    <div class="mt-3">
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full {{ $attempt->passed ? 'bg-green-600' : 'bg-red-600' }}" 
                                                 style="width: {{ $attempt->score }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6">
                        {{ $attempts->links() }}
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <div class="text-6xl mb-4">📝</div>
                        <p>Aucune tentative pour le moment</p>
                    </div>
                @endif
            </div>
            
        </div>
    </div>
</x-app-layout>
