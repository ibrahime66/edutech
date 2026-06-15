<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('student.courses.index') }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white line-clamp-1">{{ $course->title }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Détails du cours</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- LEFT: Image + Infos -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Hero -->
                    <div class="card overflow-hidden">
                        <div class="h-72 sm:h-80 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <img src="{{ $course->thumbnail_url }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <!-- Tags -->
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                <span class="badge badge-primary">{{ $course->category->icon ?? '' }} {{ $course->category->name }}</span>
                                <span class="badge badge-neutral">
                                    @if($course->level === 'beginner') Débutant
                                    @elseif($course->level === 'intermediate') Intermédiaire
                                    @else Avancé @endif
                                </span>
                                <span class="badge badge-info">{{ $course->language }}</span>
                            </div>

                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">{{ $course->title }}</h2>

                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-6">
                                {{ $course->description }}
                            </p>

                            <!-- Meta grid -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach([
                                    ['label' => 'Enseignant', 'value' => $course->teacher->name,         'icon' => '👨‍🏫'],
                                    ['label' => 'Modules',    'value' => $course->modules->count(),       'icon' => '📚'],
                                    ['label' => 'Leçons',     'value' => $totalLessons,                   'icon' => '📝'],
                                    ['label' => 'Étudiants',  'value' => $studentsCount,                  'icon' => '👥'],
                                ] as $meta)
                                    <div class="text-center p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                        <div class="text-2xl mb-1">{{ $meta['icon'] }}</div>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $meta['label'] }}</p>
                                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 mt-0.5 truncate">{{ $meta['value'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            @if($course->duration_hours)
                                <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
                                    ⏱️ Durée estimée : <strong class="text-slate-700 dark:text-slate-300">{{ $course->duration_hours }} heures</strong>
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Curriculum -->
                    <div id="curriculum" class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">📖 Curriculum</h3>
                            <span class="text-xs text-slate-400">{{ $totalLessons }} leçons</span>
                        </div>
                        <div class="card-body">
                            @if($course->modules->count() > 0)
                                <div class="space-y-4">
                                    @foreach($course->modules as $moduleIndex => $module)
                                        <div class="border border-slate-100 dark:border-slate-700 rounded-xl overflow-hidden">
                                            <!-- Module header -->
                                            <div class="bg-slate-50 dark:bg-slate-700/60 px-5 py-4">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                                            Module {{ $moduleIndex + 1 }} : {{ $module->title }}
                                                        </h4>
                                                        @if($module->description)
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $module->description }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="text-right text-xs text-slate-400 flex-shrink-0 ml-4">
                                                        <span>{{ $module->lessons->count() }} leçons</span>
                                                        @if($module->duration_minutes)
                                                            <span class="ml-2">· {{ $module->duration_minutes }} min</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Lessons -->
                                            <div class="divide-y divide-slate-50 dark:divide-slate-700/60">
                                                @foreach($module->lessons as $lessonIndex => $lesson)
                                                    @php $canAccess = $isEnrolled || $lesson->is_free; @endphp
                                                    @if($canAccess)
                                                        <a href="{{ route('student.lessons.show', [$course, $module, $lesson]) }}"
                                                           class="flex items-center justify-between px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors group">
                                                    @else
                                                        <div class="flex items-center justify-between px-5 py-3 opacity-60">
                                                    @endif
                                                            <div class="flex items-center gap-3">
                                                                <span class="text-lg leading-none">
                                                                    @if($lesson->content_type === 'video') 🎥
                                                                    @elseif($lesson->content_type === 'text') 📝
                                                                    @elseif($lesson->content_type === 'pdf') 📄
                                                                    @else 🔗 @endif
                                                                </span>
                                                                <div>
                                                                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100 {{ $canAccess ? 'group-hover:text-indigo-600 dark:group-hover:text-indigo-400' : '' }}">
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
                                                            <div class="flex-shrink-0">
                                                                @if($canAccess)
                                                                    <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                    </svg>
                                                                @else
                                                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                                    </svg>
                                                                @endif
                                                            </div>
                                                    @if($canAccess) </a> @else </div> @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state py-10">
                                    <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                                        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">Aucun contenu disponible pour le moment</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Enrollment card -->
                <div class="lg:col-span-1">
                    <div class="card sticky top-24">
                        <div class="card-body">
                            @if($isEnrolled)
                                <!-- Déjà inscrit -->
                                <div class="text-center mb-5">
                                    <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/40 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                        <svg class="h-7 w-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-emerald-700 dark:text-emerald-400">Vous êtes inscrit</p>
                                </div>

                                <!-- Progress bar -->
                                <div class="mb-5">
                                    <div class="flex justify-between text-sm mb-2">
                                        <span class="text-slate-600 dark:text-slate-400">Progression</span>
                                        <span class="font-bold text-indigo-600">{{ $progressPercentage }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2.5">
                                        <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-500"
                                             style="width: {{ $progressPercentage }}%"></div>
                                    </div>
                                </div>

                                @php
                                    $firstLesson = $course->modules->first()?->lessons->first();
                                    $continueUrl = $firstLesson
                                        ? route('student.lessons.show', [$course, $course->modules->first(), $firstLesson])
                                        : '#curriculum';
                                @endphp

                                <a href="{{ $continueUrl }}"
                                   class="flex w-full items-center justify-center gap-2 px-5 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors mb-3">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Continuer le cours
                                </a>

                                <form action="{{ route('student.courses.unenroll', $course) }}"
                                      method="POST"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir vous désinscrire ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full px-4 py-2 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-sm font-medium rounded-xl hover:bg-red-100 dark:hover:bg-red-900/30 border border-red-100 dark:border-red-800 transition-colors">
                                        Se désinscrire
                                    </button>
                                </form>

                            @else
                                <!-- Pas encore inscrit -->
                                <div class="text-center mb-5">
                                    @if($course->price > 0)
                                        <p class="text-3xl font-bold text-indigo-600">
                                            {{ number_format($course->price, 0, ',', ' ') }} FCFA
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">Accès illimité après inscription</p>
                                    @else
                                        <p class="text-3xl font-bold text-emerald-600">Gratuit</p>
                                        <p class="text-xs text-slate-400 mt-1">Accès immédiat</p>
                                    @endif
                                </div>

                                <form action="{{ route('student.courses.enroll', $course) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-center gap-2 px-5 py-3 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm hover:shadow-md">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                        </svg>
                                        S'inscrire maintenant
                                    </button>
                                </form>

                                <ul class="mt-5 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                                    @foreach([
                                        'Accès illimité au contenu',
                                        $totalLessons . ' leçons disponibles',
                                        'Certificat de complétion',
                                        $course->duration_hours ? $course->duration_hours . 'h de contenu' : null,
                                    ] as $feature)
                                        @if($feature)
                                            <li class="flex items-center gap-2">
                                                <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $feature }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
