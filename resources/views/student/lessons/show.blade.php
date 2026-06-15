@extends('layouts.app')

@section('title', $lesson->title . ' — ' . $course->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ══ Contenu principal ══════════════════════════════════ -->
        <div class="lg:col-span-2 space-y-5">

            <!-- Header leçon -->
            <div class="card p-5">
                <!-- Breadcrumb -->
                <nav class="breadcrumb mb-4" aria-label="Fil d'Ariane">
                    <a href="{{ route('student.courses.index') }}" class="hover:text-indigo-600 transition-colors">Catalogue</a>
                    <svg class="breadcrumb-sep h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <a href="{{ route('student.courses.show', $course) }}" class="hover:text-indigo-600 transition-colors">{{ Str::limit($course->title, 28) }}</a>
                    <svg class="breadcrumb-sep h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-slate-600 font-medium">{{ Str::limit($lesson->title, 28) }}</span>
                </nav>

                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <h1 class="text-xl font-bold text-slate-900 leading-snug">{{ $lesson->title }}</h1>
                        <p class="text-sm text-slate-500 mt-1">{{ $module->title }}</p>
                    </div>
                    @if($progress->completed)
                        <span class="badge badge-success flex-shrink-0">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Complété
                        </span>
                    @endif
                </div>
            </div>

            <!-- Contenu de la leçon -->
            <div class="card overflow-hidden">
                @if($lesson->content_type === 'video')
                    @php
                        $url       = $lesson->content_url_full ?? $lesson->content_url ?? '';
                        $isYoutube = str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be');
                        $isVimeo   = str_contains($url, 'vimeo.com');
                        $youtubeId = null;
                        if ($isYoutube) {
                            preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/', $url, $m);
                            $youtubeId = $m[1] ?? null;
                        }
                        $vimeoId = null;
                        if ($isVimeo) {
                            preg_match('/vimeo\.com\/(\d+)/', $url, $m);
                            $vimeoId = $m[1] ?? null;
                        }
                    @endphp
                    <div class="relative bg-black" style="padding-top: 56.25%;">
                        @if($isYoutube && $youtubeId)
                            <iframe class="absolute inset-0 w-full h-full"
                                    src="https://www.youtube.com/embed/{{ $youtubeId }}?rel=0&modestbranding=1"
                                    title="{{ $lesson->title }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                        @elseif($isVimeo && $vimeoId)
                            <iframe class="absolute inset-0 w-full h-full"
                                    src="https://player.vimeo.com/video/{{ $vimeoId }}"
                                    title="{{ $lesson->title }}" frameborder="0"
                                    allow="autoplay; fullscreen; picture-in-picture"
                                    allowfullscreen></iframe>
                        @else
                            <video id="lesson-video" class="absolute inset-0 w-full h-full"
                                   controls preload="metadata" onended="markAsCompleted()">
                                <source src="{{ $url }}" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture vidéo.
                            </video>
                        @endif
                    </div>

                @elseif($lesson->content_type === 'pdf')
                    <div style="min-height: 600px;">
                        <canvas id="pdf-canvas" class="w-full"></canvas>
                        <div class="bg-slate-50 dark:bg-slate-700/50 border-t border-slate-100 dark:border-slate-700 px-5 py-3 flex items-center justify-between">
                            <button id="pdf-prev"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                Précédent
                            </button>
                            <span class="text-sm text-slate-500 dark:text-slate-400">
                                Page <span id="pdf-page-num" class="font-semibold text-slate-800 dark:text-slate-200">1</span>
                                / <span id="pdf-page-count" class="font-semibold text-slate-800 dark:text-slate-200">1</span>
                            </span>
                            <button id="pdf-next"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                Suivant
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                @elseif($lesson->content_type === 'text')
                    <div class="prose prose-slate prose-sm sm:prose-base max-w-none p-8">
                        {!! $lesson->content_body !!}
                    </div>

                @elseif($lesson->content_type === 'link')
                    <div class="p-10 text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Ressource externe</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Cette leçon vous redirige vers une ressource externe.</p>
                        <a href="{{ $lesson->content_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-sm"
                           onclick="markAsCompleted()">
                            Ouvrir la ressource
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Actions leçon -->
            <div class="card p-5">
                <div class="flex items-center justify-between gap-4 flex-wrap">
                    <button id="complete-lesson-btn"
                            onclick="markAsCompleted()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 {{ $progress->completed ? 'bg-emerald-600 cursor-default' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white text-sm font-semibold rounded-xl transition-all duration-200 shadow-sm"
                            @if($progress->completed) disabled @endif>
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ $progress->completed ? 'Déjà complété' : 'Marquer comme complété' }}
                    </button>
                    <span class="text-sm text-slate-400">
                        Leçon {{ $navigation['current_index'] }} / {{ $navigation['total'] }}
                    </span>
                </div>
            </div>

            <!-- Navigation prev / next -->
            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    @if($navigation['prev'])
                        <a href="{{ route('student.lessons.show', [$course, $navigation['prev']['module'], $navigation['prev']['lesson']]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:border-slate-300 dark:hover:border-slate-500 transition-all duration-150">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Précédente
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($navigation['next'])
                        <a href="{{ route('student.lessons.show', [$course, $navigation['next']['module'], $navigation['next']['lesson']]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-150 shadow-sm">
                            Suivante
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('student.courses.show', $course) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-all duration-150 shadow-sm">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Terminer le cours
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- ══ Sidebar progression ════════════════════════════════ -->
        <div class="lg:col-span-1 space-y-5">

            <!-- Progression card — sticky -->
            <div class="card p-5 lg:sticky lg:top-6">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-4">Progression du cours</h3>

                <!-- Progress bar -->
                <div class="mb-4">
                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 mb-2">
                        <span>{{ $courseProgress['completed'] }} / {{ $courseProgress['total'] }} leçons</span>
                        <span class="font-bold text-indigo-600">{{ number_format($courseProgress['percentage'], 0) }}%</span>
                    </div>
                    <div class="progress-bar h-2">
                        <div class="progress-fill bg-indigo-600 h-2"
                             style="width: {{ $courseProgress['percentage'] }}%"
                             role="progressbar"
                             aria-valuenow="{{ $courseProgress['percentage'] }}"
                             aria-valuemin="0"
                             aria-valuemax="100"></div>
                    </div>
                </div>

                <a href="{{ route('student.courses.show', $course) }}"
                   class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:border-slate-300 dark:hover:border-slate-500 transition-all duration-150">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Retour au cours
                </a>
            </div>

            <!-- Table des matières -->
            <div class="card p-5">
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-4">Contenu du cours</h3>

                <div class="space-y-3">
                    @foreach($course->modules as $mod)
                        <div class="border border-slate-100 dark:border-slate-700 rounded-xl overflow-hidden">
                            <div class="bg-slate-50 dark:bg-slate-700/50 px-4 py-2.5 border-b border-slate-100 dark:border-slate-700">
                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $mod->title }}</p>
                            </div>
                            <div class="divide-y divide-slate-50 dark:divide-slate-700/50">
                                @foreach($mod->lessons as $les)
                                    @php
                                        $lesProgress = App\Models\ProgressRecord::where('user_id', auth()->id())
                                            ->where('lesson_id', $les->id)->first();
                                        $isCompleted = $lesProgress && $lesProgress->completed;
                                        $isCurrent   = $les->id === $lesson->id;
                                    @endphp
                                    <a href="{{ route('student.lessons.show', [$course, $mod, $les]) }}"
                                       class="flex items-center justify-between px-3 py-2.5 transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/50
                                              {{ $isCurrent ? 'bg-indigo-50 dark:bg-indigo-900/30' : '' }}">
                                        <div class="flex items-center gap-2 flex-1 min-w-0">
                                            @if($isCompleted)
                                                <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif($isCurrent)
                                                <svg class="h-4 w-4 text-indigo-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <svg class="h-4 w-4 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10" stroke-width="1.5"/>
                                                </svg>
                                            @endif
                                            <span class="text-xs truncate leading-snug
                                                {{ $isCurrent   ? 'text-indigo-700 dark:text-indigo-400 font-semibold'  : '' }}
                                                {{ $isCompleted ? 'text-emerald-600 dark:text-emerald-400'               : '' }}
                                                {{ !$isCurrent && !$isCompleted ? 'text-slate-600 dark:text-slate-400' : '' }}">
                                                {{ $les->title }}
                                            </span>
                                        </div>
                                        @if($les->duration_minutes)
                                            <span class="text-[10px] text-slate-400 ml-2 flex-shrink-0">
                                                {{ $les->duration_minutes }}m
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Prose styles pour le contenu texte */
.prose { max-width: none; color: #334155; line-height: 1.75; }
.prose h2 { font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 1.5rem 0 0.75rem; }
.prose h3 { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin: 1.25rem 0 0.5rem; }
.prose p  { margin: 0.75rem 0; }
.prose a  { color: #4f46e5; text-decoration: underline; }
.prose strong { color: #0f172a; font-weight: 600; }
.prose img { border-radius: 0.75rem; margin: 1.5rem 0; max-width: 100%; height: auto; }
.prose pre {
    background: #1e293b; color: #e2e8f0;
    border-radius: 0.75rem; padding: 1.25rem;
    overflow-x: auto; font-size: 0.875rem; line-height: 1.6;
}
.prose code {
    background: #f1f5f9; color: #4f46e5;
    padding: 0.15rem 0.4rem;
    border-radius: 0.375rem; font-size: 0.875em;
}
.prose pre code { background: transparent; color: #e2e8f0; padding: 0; }
.prose blockquote {
    border-left: 4px solid #e0e7ff; padding-left: 1rem;
    color: #64748b; font-style: italic; margin: 1rem 0;
}
.prose ul { list-style: disc; padding-left: 1.5rem; margin: 0.75rem 0; }
.prose ol { list-style: decimal; padding-left: 1.5rem; margin: 0.75rem 0; }
.prose li { margin: 0.375rem 0; }
.prose table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
.prose th, .prose td { border: 1px solid #e2e8f0; padding: 0.5rem 0.75rem; text-align: left; }
.prose th { background: #f8fafc; font-weight: 600; color: #0f172a; }
</style>
@endpush

@push('scripts')
@if($lesson->content_type === 'pdf')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
const pdfUrl = '{{ $lesson->content_url_full }}';
let pdfDoc = null, pageNum = 1, pageRendering = false, pageNumPending = null;
const scale = 1.5;
const canvas = document.getElementById('pdf-canvas');
const ctx    = canvas.getContext('2d');

pdfjsLib.getDocument(pdfUrl).promise.then(doc => {
    pdfDoc = doc;
    document.getElementById('pdf-page-count').textContent = doc.numPages;
    renderPage(pageNum);
});

function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(page => {
        const vp = page.getViewport({ scale });
        canvas.height = vp.height;
        canvas.width  = vp.width;
        page.render({ canvasContext: ctx, viewport: vp }).promise.then(() => {
            pageRendering = false;
            if (pageNumPending !== null) { renderPage(pageNumPending); pageNumPending = null; }
        });
    });
    document.getElementById('pdf-page-num').textContent = num;
}

function queuePage(num) { pageRendering ? (pageNumPending = num) : renderPage(num); }

document.getElementById('pdf-prev').addEventListener('click', () => { if (pageNum > 1) { pageNum--; queuePage(pageNum); } });
document.getElementById('pdf-next').addEventListener('click', () => {
    if (pageNum >= pdfDoc.numPages) {
        if (!{{ $progress->completed ? 'true' : 'false' }}) markAsCompleted();
        return;
    }
    pageNum++; queuePage(pageNum);
});
</script>
@endif

<script>
function markAsCompleted() {
    const btn = document.getElementById('complete-lesson-btn');
    if (!btn || btn.disabled) return;

    fetch('{{ route('student.lessons.complete', $lesson) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.disabled = true;
            btn.classList.replace('bg-indigo-600', 'bg-emerald-600');
            btn.classList.remove('hover:bg-indigo-700');
            btn.innerHTML = `
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Leçon complétée !`;
            setTimeout(() => location.reload(), 1200);
        }
    });
}

function updateProgress(percentage, watchDuration) {
    fetch('{{ route('student.lessons.updateProgress', $lesson) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ completion_percentage: percentage, watch_duration_seconds: watchDuration }),
    });
}

// ── Tracking du temps passé sur la leçon ──────────────────────────────────────
(function () {
    // Durée accumulée depuis le dernier envoi (en secondes)
    let sessionSeconds = 0;
    let intervalId     = null;
    let lastFlushAt    = 0; // timestamp du dernier envoi

    function flushTime() {
        if (sessionSeconds <= 0) return;
        const toSend   = sessionSeconds;
        sessionSeconds = 0;
        lastFlushAt    = Date.now();

        // Envoyer uniquement la durée (percentage = 0 → le contrôleur ne rétrogradera pas)
        fetch('{{ route('student.lessons.updateProgress', $lesson) }}', {
            method  : 'POST',
            headers : { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body    : JSON.stringify({ completion_percentage: 0, watch_duration_seconds: toSend }),
            keepalive: true,
        }).catch(() => {}); // silencieux en cas de perte réseau
    }

    // ── Vidéo HTML5 native ───────────────────────────────────────────────────
    @if($lesson->content_type === 'video')
    const video = document.getElementById('lesson-video');
    if (video) {
        let trackingActive = false;

        video.addEventListener('play', () => {
            if (trackingActive) return;
            trackingActive = true;
            intervalId = setInterval(() => { sessionSeconds++; }, 1000);
        });

        video.addEventListener('pause',  () => { clearInterval(intervalId); trackingActive = false; flushTime(); });
        video.addEventListener('ended',  () => { clearInterval(intervalId); trackingActive = false; flushTime(); });
        video.addEventListener('seeking',() => { clearInterval(intervalId); trackingActive = false; flushTime(); });
        video.addEventListener('seeked', () => {
            if (!video.paused) {
                trackingActive = true;
                intervalId = setInterval(() => { sessionSeconds++; }, 1000);
            }
        });

        // Envoi périodique toutes les 30 s pendant la lecture
        setInterval(() => {
            if (!video.paused && sessionSeconds > 0) flushTime();
        }, 30000);
    }
    @endif

    // ── Temps passé sur les leçons non-vidéo (texte, PDF, lien) ────────────
    @if($lesson->content_type !== 'video')
    let pageVisible = !document.hidden;
    let tickId      = null;

    function startTick() {
        if (tickId) return;
        tickId = setInterval(() => { if (pageVisible) sessionSeconds++; }, 1000);
    }

    function stopTick() { clearInterval(tickId); tickId = null; }

    document.addEventListener('visibilitychange', () => {
        pageVisible = !document.hidden;
        if (pageVisible) { startTick(); } else { flushTime(); stopTick(); }
    });

    startTick();

    // Envoi périodique toutes les 60 s
    setInterval(flushTime, 60000);
    @endif

    // ── Envoi avant fermeture / navigation ──────────────────────────────────
    window.addEventListener('beforeunload', flushTime);
    window.addEventListener('pagehide',     flushTime);
})();
</script>
@endpush
