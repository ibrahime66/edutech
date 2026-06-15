<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mes Cours</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Vos inscriptions et progressions</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Stats -->
            @if($enrollments->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach([
                        ['label' => 'Cours inscrits', 'value' => $enrollments->total(),                                                                   'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50 dark:bg-indigo-900/30',  'icon' => '📚'],
                        ['label' => 'Complétés',      'value' => $enrollments->filter(fn($e) => $e->completed_at)->count(),                                'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/30','icon' => '✅'],
                        ['label' => 'En cours',       'value' => $enrollments->filter(fn($e) => !$e->completed_at && $e->progress_percentage > 0)->count(),'color' => 'text-amber-600',   'bg' => 'bg-amber-50 dark:bg-amber-900/30',   'icon' => '⏳'],
                        ['label' => 'Certificats',    'value' => $enrollments->filter(fn($e) => $e->certificate_issued)->count(),                          'color' => 'text-purple-600',  'bg' => 'bg-purple-50 dark:bg-purple-900/30', 'icon' => '📜'],
                    ] as $stat)
                        <div class="card p-5 text-center">
                            <div class="text-2xl mb-1">{{ $stat['icon'] }}</div>
                            <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Grid de cours -->
            @if($enrollments->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($enrollments as $enrollment)
                        @php $course = $enrollment->course; $progress = $enrollment->progress_percentage; @endphp
                        <div class="card group overflow-hidden hover:shadow-card-lg hover:-translate-y-0.5 transition-all duration-200">

                            <div class="relative h-44 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                <img src="{{ $course->thumbnail_url }}"
                                     alt="{{ $course->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute top-3 right-3 px-2.5 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-full shadow text-sm font-bold text-indigo-600">
                                    {{ $progress }}%
                                </div>
                                @if($enrollment->completed_at)
                                    <div class="absolute top-3 left-3">
                                        <span class="badge badge-success">✓ Complété</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="badge badge-primary text-[10px]">{{ $course->category->icon ?? '' }} {{ $course->category->name }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 mb-1.5">{{ $course->title }}</h3>
                                <p class="text-xs text-slate-400 mb-3">👨‍🏫 {{ $course->teacher->name }}</p>

                                <!-- Progress bar -->
                                <div class="mb-4">
                                    <div class="flex justify-between text-xs mb-1.5">
                                        <span class="text-slate-500 dark:text-slate-400">Progression</span>
                                        <span class="font-bold text-indigo-600">{{ $progress }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2">
                                        <div class="h-2 rounded-full transition-all {{ $progress >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }}"
                                             style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between text-xs text-slate-400 mb-4 pb-4 border-b border-slate-100 dark:border-slate-700">
                                    <span>📚 {{ $course->modules->count() }} modules</span>
                                    <span>📝 {{ $course->modules->sum(fn($m) => $m->lessons->count()) }} leçons</span>
                                </div>

                                <a href="{{ route('student.courses.show', $course) }}"
                                   class="flex w-full items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-xs font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                    @if($progress === 0) 🚀 Commencer
                                    @elseif($progress >= 100) 🔍 Revoir le cours
                                    @else 📖 Continuer @endif
                                </a>

                                <p class="text-xs text-slate-400 text-center mt-3">
                                    Inscrit le {{ $enrollment->enrolled_at->format('d/m/Y') }}
                                </p>

                                @if($enrollment->certificate_issued)
                                    <a href="{{ route('student.certificates.index') }}"
                                       class="block text-center text-xs text-emerald-600 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-300 mt-2 transition-colors">
                                        📜 Voir le certificat
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>{{ $enrollments->links() }}</div>

            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                            <span class="text-3xl">📚</span>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun cours inscrit</p>
                        <p class="text-xs text-slate-400 mt-1">Explorez le catalogue pour commencer à apprendre</p>
                        <a href="{{ route('student.courses.index') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            🔍 Explorer les cours
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
