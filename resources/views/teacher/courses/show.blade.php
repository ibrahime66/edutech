@extends('layouts.app')

@section('title', $course->title . ' — Détails du cours')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center text-sm text-slate-500 dark:text-slate-400 mb-6">
        <a href="{{ route('teacher.courses.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Mes cours</a>
        <svg class="mx-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-slate-800 dark:text-slate-200 font-medium truncate max-w-xs">{{ $course->title }}</span>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 rounded-xl px-4 py-3 flex items-center gap-2">
            <svg class="h-5 w-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 rounded-xl px-4 py-3 flex items-center gap-2">
            <svg class="h-5 w-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="card overflow-hidden mb-6">
        <div class="md:flex">
            <div class="md:w-72 md:flex-shrink-0">
                <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}"
                     class="w-full h-56 md:h-full object-cover">
            </div>
            <div class="flex-1 p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                    <div class="flex flex-wrap gap-2">
                        @php
                            $statusBadge = match($course->status) {
                                'published'    => 'badge-success',
                                'draft'        => 'badge-neutral',
                                'under_review' => 'badge-warning',
                                'rejected'     => 'badge-danger',
                                default        => 'badge-neutral',
                            };
                            $statusLabel = match($course->status) {
                                'published'    => 'Publié',
                                'draft'        => 'Brouillon',
                                'under_review' => 'En révision',
                                'rejected'     => 'Rejeté',
                                default        => $course->status,
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                        <span class="badge badge-neutral">
                            @if($course->level === 'beginner') 🟢 Débutant
                            @elseif($course->level === 'intermediate') 🟡 Intermédiaire
                            @else 🔴 Avancé @endif
                        </span>
                        @if($course->category)
                            <span class="badge badge-primary">{{ $course->category->icon ?? '📂' }} {{ $course->category->name }}</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('teacher.courses.edit', $course) }}"
                           class="inline-flex items-center gap-1 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Modifier
                        </a>
                        <a href="{{ route('teacher.courses.preview', $course) }}"
                           class="inline-flex items-center gap-1 px-4 py-2 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-600 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Prévisualiser
                        </a>
                        @php $firstLesson = $course->modules->first()?->lessons->first(); $firstModule = $course->modules->first(); @endphp
                        @if($firstLesson && $firstModule)
                            <a href="{{ route('teacher.courses.modules.lessons.show', [$course, $firstModule, $firstLesson]) }}"
                               class="inline-flex items-center gap-1 px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Lire le cours
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-400 dark:text-slate-500 text-sm font-medium rounded-lg cursor-not-allowed select-none"
                                  title="Ajoutez d'abord au moins une leçon">
                                Lire le cours
                            </span>
                        @endif
                        @if(in_array($course->status, ['draft', 'rejected']))
                            <form action="{{ route('teacher.courses.submit', $course) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Soumettre
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">{{ $course->title }}</h1>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4">{{ Str::limit($course->description, 200) }}</p>

                <div class="flex flex-wrap gap-4 text-sm text-slate-500 dark:text-slate-400">
                    <span>📅 Créé le {{ $course->created_at->format('d/m/Y') }}</span>
                    @if($course->published_at)
                        <span class="text-emerald-600">✅ Publié le {{ $course->published_at->format('d/m/Y') }}</span>
                    @endif
                    <span>🌍 {{ strtoupper($course->language ?? 'fr') }}</span>
                </div>

                @if($course->status === 'rejected' && $course->rejection_reason)
                    <div class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-3">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-300 mb-1">⚠️ Raison du rejet :</p>
                        <p class="text-sm text-red-700 dark:text-red-400">{{ $course->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['label' => 'Modules',     'value' => $stats['total_modules'],     'color' => 'text-indigo-600',  'bg' => 'bg-indigo-100 dark:bg-indigo-900/40'],
            ['label' => 'Leçons',      'value' => $stats['total_lessons'],     'color' => 'text-emerald-600', 'bg' => 'bg-emerald-100 dark:bg-emerald-900/40'],
            ['label' => 'Étudiants',   'value' => $stats['total_enrollments'], 'color' => 'text-purple-600',  'bg' => 'bg-purple-100 dark:bg-purple-900/40'],
            ['label' => 'Durée',       'value' => (floor($stats['total_duration']/60) > 0 ? floor($stats['total_duration']/60).'h ' : '') . ($stats['total_duration']%60).'min', 'color' => 'text-amber-600', 'bg' => 'bg-amber-100 dark:bg-amber-900/40'],
        ] as $stat)
            <div class="card p-5 flex items-center gap-4">
                <div class="w-12 h-12 {{ $stat['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="h-6 w-6 {{ $stat['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Content : Modules & Lessons --}}
    <div class="card overflow-hidden mb-6">
        <div class="card-header">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Contenu du cours</h2>
            <a href="{{ route('teacher.courses.edit', $course) }}"
               class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                ✏️ Gérer le contenu
            </a>
        </div>

        @forelse($course->modules as $module)
            <div class="border-b border-slate-100 dark:border-slate-700 last:border-0" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition text-left">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-700 dark:text-indigo-400 font-bold text-sm flex-shrink-0">
                        {{ $loop->iteration }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $module->title }}</p>
                        @if($module->description)
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ $module->description }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-500 dark:text-slate-400 flex-shrink-0">
                        <span>{{ $module->lessons->count() }} leçon{{ $module->lessons->count() > 1 ? 's' : '' }}</span>
                        @if($module->duration_minutes)
                            <span>{{ $module->duration_minutes }} min</span>
                        @endif
                        <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <div x-show="open" x-transition class="px-6 pb-4 space-y-1">
                    @forelse($module->lessons as $lesson)
                        @php
                            $icons = [
                                'video' => 'text-blue-500 bg-blue-50 dark:bg-blue-900/30',
                                'pdf'   => 'text-red-500 bg-red-50 dark:bg-red-900/30',
                                'text'  => 'text-emerald-500 bg-emerald-50 dark:bg-emerald-900/30',
                                'link'  => 'text-purple-500 bg-purple-50 dark:bg-purple-900/30',
                            ];
                            $iconClass = $icons[$lesson->content_type] ?? $icons['text'];
                        @endphp
                        <a href="{{ route('teacher.courses.modules.lessons.show', [$course, $module, $lesson]) }}"
                           class="flex items-center gap-3 py-2.5 px-3 rounded-xl hover:bg-amber-50 dark:hover:bg-amber-900/20 transition group">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $iconClass }}">
                                <span class="text-sm leading-none">
                                    @if($lesson->content_type === 'video') 🎥
                                    @elseif($lesson->content_type === 'pdf') 📄
                                    @elseif($lesson->content_type === 'text') 📝
                                    @else 🔗 @endif
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate group-hover:text-amber-700 dark:group-hover:text-amber-400">{{ $lesson->title }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-slate-400 capitalize">{{ $lesson->content_type }}</span>
                                    @if($lesson->is_free)
                                        <span class="badge badge-success text-[10px]">Gratuit</span>
                                    @endif
                                </div>
                            </div>
                            @if($lesson->duration_minutes)
                                <span class="text-xs text-slate-400 flex-shrink-0">{{ $lesson->duration_minutes }} min</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-sm text-slate-400 dark:text-slate-500 italic py-2 px-3">Aucune leçon dans ce module</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="card-body">
                <div class="empty-state py-10">
                    <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">Aucun module pour l'instant.</p>
                    <a href="{{ route('teacher.courses.edit', $course) }}"
                       class="mt-3 text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium transition-colors">
                        ➕ Ajouter un module
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Danger zone --}}
    @if($course->status === 'draft' && $stats['total_enrollments'] === 0)
        <div class="card border-2 border-red-200 dark:border-red-900/50 mb-6">
            <div class="card-header bg-red-50/50 dark:bg-red-900/10">
                <h3 class="text-xs font-semibold text-red-700 dark:text-red-400">Zone dangereuse</h3>
            </div>
            <div class="card-body">
                <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">La suppression est irréversible et supprimera tous les modules et leçons associés.</p>
                <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST"
                      onsubmit="return confirm('Supprimer définitivement ce cours et tout son contenu ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer ce cours
                    </button>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection
