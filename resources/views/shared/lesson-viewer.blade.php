@extends('layouts.app')

@section('title', $lesson->title . ' — ' . $course->title)

@php
    /* Helper : construit l'URL vers une leçon selon le rôle */
    $lessonUrl = function ($mod, $les) use ($course, $viewerRole): string {
        return $viewerRole === 'teacher'
            ? route('teacher.courses.modules.lessons.show', [$course, $mod, $les])
            : route('admin.courses.modules.lessons.show',  [$course, $mod, $les]);
    };

    /* Icônes par type de contenu */
    $typeIcons = [
        'video' => '🎥',
        'pdf'   => '📄',
        'text'  => '📝',
        'link'  => '🔗',
    ];

    /* Couleur du bandeau selon le rôle */
    $bannerColor = $viewerRole === 'admin'
        ? 'bg-violet-50 border-violet-300 text-violet-800'
        : 'bg-amber-50 border-amber-300 text-amber-800';
    $roleLabel = $viewerRole === 'admin' ? 'Administrateur' : 'Enseignant';
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- ══ Bandeau mode lecture ══════════════════════════════════════ --}}
    <div class="mb-5 flex items-center justify-between gap-4 px-4 py-3 border rounded-xl {{ $bannerColor }}">
        <div class="flex items-center gap-2.5">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span class="font-semibold text-sm">Mode lecture — {{ $roleLabel }}</span>
            <span class="hidden sm:inline text-xs opacity-70">· Aucune progression enregistrée</span>
        </div>
        <a href="{{ $backUrl }}"
           class="inline-flex items-center gap-1 text-sm font-medium hover:opacity-75 transition-opacity">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            {{ $backLabel }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ══ Contenu principal ══════════════════════════════════════ --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Header leçon --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
                <h1 class="text-xl font-bold text-slate-900 leading-snug">{{ $lesson->title }}</h1>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $typeIcons[$lesson->content_type] ?? '📝' }}
                    {{ $module->title }}
                    <span class="mx-1.5 text-slate-300">·</span>
                    Leçon {{ $navigation['current_index'] }} / {{ $navigation['total'] }}
                </p>
            </div>

            {{-- Contenu de la leçon --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">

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
                        @elseif($url)
                            <video class="absolute inset-0 w-full h-full"
                                   controls preload="metadata">
                                <source src="{{ $url }}" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture vidéo.
                            </video>
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-white/60 text-sm">
                                Aucune vidéo disponible
                            </div>
                        @endif
                    </div>

                @elseif($lesson->content_type === 'pdf')
                    <div style="min-height: 600px;">
                        <canvas id="pdf-canvas" class="w-full"></canvas>
                        <div class="bg-slate-50 border-t border-slate-100 px-5 py-3 flex items-center justify-between">
                            <button id="pdf-prev"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                Précédent
                            </button>
                            <span class="text-sm text-slate-500">
                                Page <span id="pdf-page-num" class="font-semibold text-slate-800">1</span>
                                / <span id="pdf-page-count" class="font-semibold text-slate-800">1</span>
                            </span>
                            <button id="pdf-next"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Ressource externe</h3>
                        <p class="text-sm text-slate-500 mb-6">Cette leçon pointe vers une ressource externe.</p>
                        <a href="{{ $lesson->content_url }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-sm">
                            Ouvrir la ressource
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Navigation prev / next --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
                <div class="flex items-center justify-between gap-3">
                    @if($navigation['prev'])
                        <a href="{{ $lessonUrl($navigation['prev']['module'], $navigation['prev']['lesson']) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-xl hover:bg-slate-50 transition-all">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Précédente
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($navigation['next'])
                        <a href="{{ $lessonUrl($navigation['next']['module'], $navigation['next']['lesson']) }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-sm">
                            Suivante
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ $backUrl }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-all shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $backLabel }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══ Sidebar ═════════════════════════════════════════════════ --}}
        <div class="lg:col-span-1 space-y-5">

            {{-- Info mode lecture (sticky) --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5 lg:sticky lg:top-6">
                <h3 class="text-sm font-bold text-slate-800 mb-3">Informations</h3>

                <div class="flex items-start gap-2 p-3 rounded-lg
                     {{ $viewerRole === 'admin' ? 'bg-violet-50 text-violet-700' : 'bg-amber-50 text-amber-700' }}
                     text-xs mb-4">
                    <svg class="h-4 w-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Vous consultez ce contenu en <strong>mode lecture</strong>. Aucune progression n'est enregistrée.</span>
                </div>

                @if($lesson->duration_minutes)
                    <div class="flex items-center gap-2 text-sm text-slate-600 mb-2">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Durée estimée : <strong>{{ $lesson->duration_minutes }} min</strong>
                    </div>
                @endif

                <a href="{{ $backUrl }}"
                   class="mt-2 flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-xl hover:bg-slate-50 transition-all">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    {{ $backLabel }}
                </a>
            </div>

            {{-- Table des matières (toutes les leçons cliquables) --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-5">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Contenu du cours</h3>

                <div class="space-y-3">
                    @foreach($course->modules as $mod)
                        <div class="border border-slate-100 rounded-xl overflow-hidden">
                            <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-700">{{ $mod->title }}</p>
                            </div>
                            <div class="divide-y divide-slate-50">
                                @foreach($mod->lessons as $les)
                                    @php $isCurrent = $les->id === $lesson->id; @endphp
                                    <a href="{{ $lessonUrl($mod, $les) }}"
                                       class="flex items-center justify-between px-3 py-2.5 transition-colors hover:bg-slate-50
                                              {{ $isCurrent ? 'bg-indigo-50' : '' }}">
                                        <div class="flex items-center gap-2 flex-1 min-w-0">
                                            <span class="text-sm flex-shrink-0">{{ $typeIcons[$les->content_type] ?? '📝' }}</span>
                                            <span class="text-xs truncate leading-snug
                                                {{ $isCurrent ? 'text-indigo-700 font-semibold' : 'text-slate-600' }}">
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
.prose code { background: #f1f5f9; color: #4f46e5; padding: 0.15rem 0.4rem; border-radius: 0.375rem; font-size: 0.875em; }
.prose pre code { background: transparent; color: #e2e8f0; padding: 0; }
.prose blockquote { border-left: 4px solid #e0e7ff; padding-left: 1rem; color: #64748b; font-style: italic; margin: 1rem 0; }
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
        const vp = page.getViewport({ scale: 1.5 });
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
document.getElementById('pdf-next').addEventListener('click', () => { if (pageNum < pdfDoc.numPages) { pageNum++; queuePage(pageNum); } });
</script>
@endif
@endpush
