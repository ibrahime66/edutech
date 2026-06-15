@extends('layouts.app')

@section('title', 'Vérification de Certificat - EduTech')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="text-6xl mb-4">🔍</div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Vérification de Certificat</h1>
            <p class="text-gray-600">Vérifiez l'authenticité d'un certificat EduTech</p>
        </div>

        <!-- Formulaire de recherche -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <form action="{{ route('certificates.search') }}" method="POST">
                @csrf
                <div class="flex flex-col sm:flex-row gap-4">
                    <input type="text" 
                           name="uuid" 
                           value="{{ $uuid ?? '' }}"
                           placeholder="Entrez l'UUID du certificat (ex: 550e8400-e29b-41d4-a716-446655440000)"
                           class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                           required>
                    <button type="submit" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition whitespace-nowrap">
                        Vérifier
                    </button>
                </div>
                @error('uuid')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </form>
        </div>

        <!-- Résultat de la vérification -->
        @if(isset($found))
            @if($found)
                <!-- Certificat trouvé -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-2 border-green-500">
                    <!-- Badge de validation -->
                    <div class="bg-green-500 text-white py-4 px-6 text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-2xl font-bold">CERTIFICAT AUTHENTIQUE</span>
                        </div>
                    </div>
                    
                    <!-- Preview du certificat -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-12 text-white text-center">
                        <div class="text-5xl mb-4">🎓</div>
                        <h2 class="text-2xl font-bold mb-4">Certificat de Complétion</h2>
                        <div class="text-3xl font-bold bg-white bg-opacity-20 rounded-lg py-4 px-6 inline-block mb-4">
                            {{ $certificate->user->name }}
                        </div>
                        <p class="text-lg opacity-95 mb-2">a complété avec succès le cours</p>
                        <h3 class="text-xl font-bold">{{ $certificate->course->title }}</h3>
                        @if($certificate->score_obtained)
                            <div class="mt-4 bg-white bg-opacity-20 rounded-full px-5 py-2 inline-block">
                                Score: {{ number_format($certificate->score_obtained, 1) }}%
                            </div>
                        @endif
                    </div>
                    
                    <!-- Détails du certificat -->
                    <div class="p-8 bg-gray-50">
                        <h3 class="font-bold text-gray-900 text-xl mb-6">Détails du Certificat</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-700 mb-2">👤 Étudiant</h4>
                                <p class="text-gray-900 text-lg">{{ $certificate->user->name }}</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-700 mb-2">👨‍🏫 Enseignant</h4>
                                <p class="text-gray-900">{{ $certificate->course->teacher->name }}</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-700 mb-2">📚 Cours</h4>
                                <p class="text-gray-900">{{ $certificate->course->title }}</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-700 mb-2">📅 Date de délivrance</h4>
                                <p class="text-gray-900">{{ $certificate->issued_at->format('d F Y') }}</p>
                            </div>
                            
                            <div class="bg-white p-4 rounded-lg md:col-span-2">
                                <h4 class="font-semibold text-gray-700 mb-2">🆔 UUID</h4>
                                <p class="text-gray-600 text-sm font-mono break-all">{{ $certificate->uuid }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="bg-white border-t p-6 text-center">
                        <p class="text-gray-600 text-sm">
                            Ce certificat a été vérifié le {{ now()->format('d/m/Y à H:i') }} et est authentique.
                        </p>
                    </div>
                </div>
            @else
                <!-- Certificat non trouvé -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-2 border-red-500">
                    <div class="bg-red-500 text-white py-4 px-6 text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-2xl font-bold">CERTIFICAT NON TROUVÉ</span>
                        </div>
                    </div>
                    
                    <div class="p-12 text-center">
                        <div class="text-6xl mb-6">❌</div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Aucun certificat trouvé</h3>
                        <p class="text-gray-600 mb-6">
                            Le certificat avec l'UUID <code class="bg-gray-100 px-2 py-1 rounded">{{ $uuid }}</code> n'existe pas dans notre base de données.
                        </p>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-left max-w-2xl mx-auto">
                            <h4 class="font-semibold text-yellow-800 mb-3">⚠️ Cela peut signifier :</h4>
                            <ul class="space-y-2 text-yellow-700">
                                <li>• L'UUID saisi est incorrect ou incomplet</li>
                                <li>• Le certificat n'a pas été émis par EduTech</li>
                                <li>• Le certificat a été révoqué</li>
                                <li>• Il s'agit d'une tentative de fraude</li>
                            </ul>
                        </div>
                        
                        <button onclick="window.location.reload()" 
                                class="mt-8 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Essayer un autre UUID
                        </button>
                    </div>
                </div>
            @endif
        @else
            <!-- Instructions -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="font-bold text-gray-900 text-xl mb-4">Comment vérifier un certificat ?</h3>
                <ol class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <span class="bg-indigo-100 text-indigo-600 rounded-full w-6 h-6 flex items-center justify-center font-bold mr-3 flex-shrink-0 mt-0.5">1</span>
                        <span>Demandez l'UUID du certificat à la personne concernée</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-indigo-100 text-indigo-600 rounded-full w-6 h-6 flex items-center justify-center font-bold mr-3 flex-shrink-0 mt-0.5">2</span>
                        <span>Entrez l'UUID complet dans le champ ci-dessus</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-indigo-100 text-indigo-600 rounded-full w-6 h-6 flex items-center justify-center font-bold mr-3 flex-shrink-0 mt-0.5">3</span>
                        <span>Cliquez sur "Vérifier" pour valider l'authenticité</span>
                    </li>
                </ol>
                
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-blue-800 text-sm">
                        <strong>💡 Conseil :</strong> L'UUID se trouve généralement en bas du certificat PDF. 
                        Il ressemble à : <code class="bg-white px-2 py-1 rounded">550e8400-e29b-41d4-a716-446655440000</code>
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
