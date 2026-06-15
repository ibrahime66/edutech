<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.courses.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Examen du cours</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $course->title }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Contenu principal -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Hero -->
                    <div class="card overflow-hidden">
                        <div class="h-64 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <img src="{{ $course->thumbnail_url }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="card-body">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="badge badge-primary">{{ $course->category->icon }} {{ $course->category->name }}</span>
                                <span class="badge badge-neutral">{{ ucfirst($course->level) }}</span>
                                <span class="badge badge-info">{{ $course->language }}</span>
                            </div>

                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ $course->title }}</h2>

                            <div class="flex items-center gap-4 mb-4 text-sm text-slate-600 dark:text-slate-400">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $course->teacher->avatar_url }}"
                                         alt="{{ $course->teacher->name }}"
                                         class="w-7 h-7 rounded-full object-cover">
                                    <span>{{ $course->teacher->name }}</span>
                                </div>
                                <span>·</span>
                                <span>Soumis le {{ $course->updated_at->format('d/m/Y') }}</span>
                            </div>

                            <div class="prose dark:prose-invert max-w-none text-sm text-slate-700 dark:text-slate-300">
                                {!! $course->description !!}
                            </div>

                            <div class="flex flex-wrap gap-4 mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                                @if($course->duration_hours)
                                    <p class="text-sm text-slate-600 dark:text-slate-400">
                                        ⏱️ Durée : <strong class="text-slate-800 dark:text-slate-200">{{ $course->duration_hours }} h</strong>
                                    </p>
                                @endif
                                @if($course->price > 0)
                                    <p class="text-sm text-slate-600 dark:text-slate-400">
                                        💰 Prix : <strong class="text-slate-800 dark:text-slate-200">{{ number_format($course->price, 0, ',', ' ') }} FCFA</strong>
                                    </p>
                                @else
                                    <span class="badge badge-success">Gratuit</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Curriculum -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Contenu du cours</h3>
                            <span class="text-xs text-slate-400">{{ $course->modules->count() }} modules</span>
                        </div>
                        <div class="card-body space-y-3">
                            @foreach($course->modules as $moduleIndex => $module)
                                <div class="border border-slate-100 dark:border-slate-700 rounded-xl overflow-hidden">
                                    <!-- Module Header -->
                                    <div class="flex items-center justify-between px-4 py-3 bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                                Module {{ $moduleIndex + 1 }} : {{ $module->title }}
                                            </p>
                                            @if($module->description)
                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $module->description }}</p>
                                            @endif
                                        </div>
                                        <span class="text-xs text-slate-400">
                                            {{ $module->lessons->count() }} leçons
                                            @if($module->duration_minutes) · {{ $module->duration_minutes }} min @endif
                                        </span>
                                    </div>

                                    <!-- Lessons -->
                                    <div class="divide-y divide-slate-100 dark:divide-slate-700">
                                        @foreach($module->lessons as $lessonIndex => $lesson)
                                            <a href="{{ route('admin.courses.modules.lessons.show', [$course, $module, $lesson]) }}"
                                               class="flex items-center justify-between px-4 py-3 hover:bg-violet-50 dark:hover:bg-violet-900/20 transition-colors group">
                                                <div class="flex items-center gap-3">
                                                    <span class="text-lg leading-none">
                                                        @if($lesson->content_type === 'video') 🎥
                                                        @elseif($lesson->content_type === 'text') 📝
                                                        @elseif($lesson->content_type === 'pdf') 📄
                                                        @else 🔗 @endif
                                                    </span>
                                                    <div>
                                                        <p class="text-sm font-medium text-slate-800 dark:text-slate-100 group-hover:text-violet-700 dark:group-hover:text-violet-300">
                                                            {{ $lessonIndex + 1 }}. {{ $lesson->title }}
                                                        </p>
                                                        @if($lesson->duration_minutes)
                                                            <p class="text-xs text-slate-400">{{ $lesson->duration_minutes }} min</p>
                                                        @endif
                                                    </div>
                                                    @if($lesson->is_free)
                                                        <span class="badge badge-success text-[10px]">Gratuit</span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs text-slate-400 uppercase">{{ $lesson->content_type }}</span>
                                                    <svg class="h-4 w-4 text-violet-400 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Stats -->
                    <div class="card sticky top-20">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Statistiques</h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3 text-sm">
                                @foreach([
                                    ['label' => 'Modules',         'value' => $stats['total_modules']],
                                    ['label' => 'Leçons',          'value' => $stats['total_lessons']],
                                    ['label' => 'Vidéos',          'value' => $stats['video_lessons']],
                                    ['label' => 'PDFs',            'value' => $stats['pdf_lessons']],
                                    ['label' => 'Textes',          'value' => $stats['text_lessons']],
                                    ['label' => 'Liens externes',  'value' => $stats['link_lessons']],
                                ] as $stat)
                                    <div class="flex items-center justify-between py-2 border-b border-slate-50 dark:border-slate-700/50 last:border-0">
                                        <span class="text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</span>
                                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $stat['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Score Qualité -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Critères de qualité</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-slate-500 dark:text-slate-400">Score global</span>
                                    <span class="text-2xl font-bold {{ $qualityScore >= 80 ? 'text-emerald-600' : ($qualityScore >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                                        {{ $qualityScore }}%
                                    </span>
                                </div>
                                <div class="progress-bar h-2">
                                    <div class="progress-fill h-2 {{ $qualityScore >= 80 ? 'bg-emerald-500' : ($qualityScore >= 60 ? 'bg-amber-500' : 'bg-red-500') }}"
                                         style="width: {{ $qualityScore }}%"></div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                @foreach($qualityChecks as $check => $passed)
                                    <div class="flex items-center gap-2">
                                        @if($passed)
                                            <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        @else
                                            <svg class="h-4 w-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                        @endif
                                        <span class="text-xs {{ $passed ? 'text-slate-700 dark:text-slate-300' : 'text-red-600 dark:text-red-400' }}">
                                            @if($check === 'has_thumbnail') Image de couverture
                                            @elseif($check === 'has_description') Description complète (≥100 mots)
                                            @elseif($check === 'has_category') Catégorie définie
                                            @elseif($check === 'has_level') Niveau défini
                                            @elseif($check === 'min_modules') Au moins 1 module
                                            @elseif($check === 'min_lessons') Au moins 2 leçons
                                            @elseif($check === 'has_duration') Durée estimée
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Actions</h3>
                        </div>
                        <div class="card-body space-y-3">
                            @php
                                $firstModule = $course->modules->first();
                                $firstLesson = $firstModule?->lessons->first();
                            @endphp
                            @if($firstLesson && $firstModule)
                            <a href="{{ route('admin.courses.modules.lessons.show', [$course, $firstModule, $firstLesson]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-violet-600 text-white font-semibold rounded-xl hover:bg-violet-700 transition-colors shadow-sm">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Visionner le cours
                            </a>
                            @endif

                            <form action="{{ route('admin.courses.approve', $course) }}" method="POST"
                                  onsubmit="return confirm('Approuver et publier ce cours ?')">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Approuver et publier
                                </button>
                            </form>

                            <button onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition-colors shadow-sm">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                Rejeter
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Rejet -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-slate-900/60 dark:bg-slate-950/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-card-xl border border-slate-100 dark:border-slate-700 max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Rejeter le cours</h3>
                    <button onclick="document.getElementById('rejectModal').classList.add('hidden')"
                            class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                            aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.courses.reject', $course) }}" method="POST">
                    @csrf
                    <div class="mb-5">
                        <label for="rejection_reason" class="form-label">
                            Raison du rejet <span class="text-red-500">*</span>
                        </label>
                        <textarea name="rejection_reason"
                                  id="rejection_reason"
                                  rows="5"
                                  required
                                  minlength="10"
                                  maxlength="1000"
                                  class="form-input resize-none"
                                  placeholder="Expliquez pourquoi ce cours est rejeté (minimum 10 caractères)...">{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                        <p class="form-hint">Cette raison sera envoyée par email à l'enseignant.</p>
                    </div>

                    <div class="flex gap-3">
                        <button type="button"
                                onclick="document.getElementById('rejectModal').classList.add('hidden')"
                                class="flex-1 px-4 py-2.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors">
                            Confirmer le rejet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
