@extends('layouts.app')

@section('title', 'Prévisualisation - ' . $course->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Alert Preview Mode -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span class="text-blue-700 font-medium">Mode Prévisualisation</span>
            </div>
            <a href="{{ route('teacher.courses.edit', $course) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                ← Retour à l'édition
            </a>
        </div>
    </div>

    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        @if($course->thumbnail)
            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-96 object-cover">
        @else
            <div class="w-full h-96 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                <span class="text-white text-6xl">🎓</span>
            </div>
        @endif

        <div class="p-8">
            <!-- Course Title & Category -->
            <div class="mb-4">
                @if($course->category)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $course->category->name }}
                    </span>
                @endif
                <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                    @if($course->level === 'beginner') bg-green-100 text-green-800
                    @elseif($course->level === 'intermediate') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800
                    @endif">
                    @php
                        $levelLabels = [
                            'beginner'     => '🟢 Débutant',
                            'intermediate' => '🟡 Intermédiaire',
                            'advanced'     => '🔴 Avancé',
                        ];
                    @endphp
                    {{ $levelLabels[$course->level] ?? ucfirst($course->level ?? 'Débutant') }}
                </span>
            </div>

            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $course->title }}</h1>

            <!-- Teacher Info -->
            <div class="flex items-center mb-6">
                <img src="{{ $course->teacher->avatar_url }}" alt="{{ $course->teacher->name }}" class="w-12 h-12 rounded-full mr-3">
                <div>
                    <p class="text-sm text-gray-600">Enseignant</p>
                    <p class="font-semibold text-gray-900">{{ $course->teacher->name }}</p>
                </div>
            </div>

            <!-- Course Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_modules'] }}</p>
                            <p class="text-sm text-gray-600">Modules</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_lessons'] }}</p>
                            <p class="text-sm text-gray-600">Leçons</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ floor($stats['total_duration'] / 60) }}h {{ $stats['total_duration'] % 60 }}min</p>
                            <p class="text-sm text-gray-600">Durée totale</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-yellow-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">
                                @if($course->price > 0)
                                    {{ number_format($course->price, 0, ',', ' ') }} FCFA
                                @else
                                    Gratuit
                                @endif
                            </p>
                            <p class="text-sm text-gray-600">Prix</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="prose max-w-none">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Description du cours</h3>
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($course->description)) !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-900">Contenu du cours</h2>
        </div>

        <div class="divide-y divide-gray-200">
            @forelse($course->modules as $module)
                <div class="p-6" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">
                    <!-- Module Header -->
                    <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                        <div class="flex items-center flex-1">
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-bold">{{ $loop->iteration }}</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $module->title }}</h3>
                                @if($module->description)
                                    <p class="text-sm text-gray-600 mt-1">{{ $module->description }}</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-2">
                                    {{ $module->lessons->count() }} leçons • 
                                    {{ $module->duration_minutes }} minutes
                                </p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Module Lessons -->
                    <div x-show="open" x-collapse class="mt-4 ml-14 space-y-2">
                        @forelse($module->lessons as $lesson)
                            <a href="{{ route('teacher.courses.modules.lessons.show', [$course, $module, $lesson]) }}"
                               class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-amber-50 hover:border hover:border-amber-100 transition group">
                                <div class="flex-shrink-0 mr-3">
                                    @if($lesson->content_type === 'video')
                                        <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                                        </svg>
                                    @elseif($lesson->content_type === 'pdf')
                                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($lesson->content_type === 'text')
                                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/>
                                            <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 group-hover:text-amber-700">{{ $lesson->title }}</p>
                                    <div class="flex items-center mt-1">
                                        @if($lesson->is_free)
                                            <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded mr-2">Gratuit</span>
                                        @endif
                                        @if($lesson->duration_minutes)
                                            <span class="text-xs text-gray-500">{{ $lesson->duration_minutes }} min</span>
                                        @endif
                                    </div>
                                </div>
                                <svg class="h-4 w-4 text-amber-400 opacity-0 group-hover:opacity-100 transition-opacity ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 italic">Aucune leçon dans ce module</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="mt-4 text-gray-600">Aucun module créé pour l'instant</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Alpine.js collapse directive
    document.addEventListener('alpine:init', () => {
        Alpine.directive('collapse', (el, { expression }, { effect, evaluateLater }) => {
            let isOpen = evaluateLater(expression)
            
            effect(() => {
                isOpen(value => {
                    if (value) {
                        el.style.height = el.scrollHeight + 'px'
                        el.style.overflow = 'hidden'
                        setTimeout(() => {
                            el.style.height = 'auto'
                            el.style.overflow = 'visible'
                        }, 300)
                    } else {
                        el.style.height = el.scrollHeight + 'px'
                        el.style.overflow = 'hidden'
                        requestAnimationFrame(() => {
                            el.style.height = '0px'
                        })
                    }
                })
            })
        })
    })
</script>
@endpush
