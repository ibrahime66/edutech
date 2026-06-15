@extends('layouts.app')

@section('title', 'Certificat - ' . $certificate->course->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('student.certificates.index') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold mb-4 inline-block">
            ← Retour à mes certificats
        </a>
        <h1 class="text-3xl font-bold text-gray-900">🏆 Votre Certificat</h1>
    </div>

    <!-- Carte de certificat -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <!-- Preview du certificat -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-12 text-white text-center">
            <div class="text-6xl mb-6">🎓</div>
            <h2 class="text-3xl font-bold mb-4">Certificat de Complétion</h2>
            <p class="text-xl opacity-95 mb-6">Ceci certifie que</p>
            <div class="text-4xl font-bold bg-white bg-opacity-20 rounded-lg py-6 px-8 inline-block">
                {{ $certificate->user->name }}
            </div>
            <p class="text-xl opacity-95 mt-6 mb-4">a complété avec succès le cours</p>
            <h3 class="text-2xl font-bold">{{ $certificate->course->title }}</h3>
            @if($certificate->score_obtained)
                <div class="mt-6 bg-white bg-opacity-20 rounded-full px-6 py-3 inline-block">
                    <span class="text-lg">Score obtenu: {{ number_format($certificate->score_obtained, 1) }}%</span>
                </div>
            @endif
        </div>
        
        <!-- Informations détaillées -->
        <div class="p-8 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">📚 Cours</h4>
                    <p class="text-gray-900">{{ $certificate->course->title }}</p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">👨‍🏫 Enseignant</h4>
                    <p class="text-gray-900">{{ $certificate->course->teacher->name ?? 'N/A' }}</p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">📅 Date de délivrance</h4>
                    <p class="text-gray-900">{{ $certificate->issued_at->format('d F Y') }}</p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">🆔 ID de vérification</h4>
                    <p class="text-gray-600 text-sm font-mono break-all">{{ $certificate->uuid }}</p>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="p-6 bg-white border-t flex flex-col sm:flex-row gap-4">
            <a href="{{ route('student.certificates.download', $certificate) }}" 
               class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold transition">
                📥 Télécharger PDF
            </a>
            
            <button onclick="copyVerificationLink()" 
                    class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold transition">
                🔗 Copier Lien de Vérification
            </button>
            
            <a href="{{ route('certificates.verify', $certificate->uuid) }}" 
               target="_blank"
               class="flex-1 text-center bg-green-100 hover:bg-green-200 text-green-700 py-3 rounded-lg font-semibold transition">
                ✓ Vérifier en Ligne
            </a>
        </div>
    </div>

    <!-- Instructions de partage -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="font-bold text-blue-900 mb-3">💡 Partagez votre réussite !</h3>
        <ul class="space-y-2 text-blue-800">
            <li>✓ Téléchargez le PDF et ajoutez-le à votre CV</li>
            <li>✓ Partagez sur LinkedIn pour valoriser votre formation</li>
            <li>✓ Envoyez le lien de vérification aux employeurs</li>
            <li>✓ Imprimez votre certificat pour l'encadrer</li>
        </ul>
    </div>
    
    <!-- Lien de vérification (caché pour JS) -->
    <input type="hidden" id="verification-link" value="{{ route('certificates.verify', $certificate->uuid) }}">
</div>

@push('scripts')
<script>
function copyVerificationLink() {
    const link = document.getElementById('verification-link').value;
    
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(link).then(() => {
            alert('✓ Lien de vérification copié dans le presse-papiers !');
        }).catch(() => {
            fallbackCopy(link);
        });
    } else {
        fallbackCopy(link);
    }
}

function fallbackCopy(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
        document.execCommand('copy');
        alert('✓ Lien de vérification copié dans le presse-papiers !');
    } catch (err) {
        alert('❌ Erreur lors de la copie. Veuillez copier manuellement: ' + text);
    }
    
    document.body.removeChild(textarea);
}
</script>
@endpush
@endsection
