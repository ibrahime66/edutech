<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EduTech — Plateforme d'apprentissage en ligne pour l'Afrique</title>
    <meta name="description" content="Accédez à des cours de qualité, apprenez à votre rythme et obtenez des certifications reconnues. EduTech rend l'apprentissage accessible à tous.">

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Anti-FOUC : applique dark class avant le premier rendu -->
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (theme === 'dark' || (!theme && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        /* Page-level custom styles */
        .hero-gradient {
            background: radial-gradient(ellipse 80% 80% at 50% -10%, rgba(99,102,241,0.15) 0%, transparent 70%);
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(-3deg);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-8px); }
        }
        .float-slow  { animation: float 5s ease-in-out infinite; }
        .float-mid   { animation: float 4s ease-in-out infinite 0.5s; }
        .float-fast  { animation: float 3.5s ease-in-out infinite 1s; }
        .scroll-indicator { animation: float 2s ease-in-out infinite; }
    </style>
</head>
<body class="font-sans antialiased bg-white text-slate-900">

    <!-- ════════════════════════════════════════════
         NAVBAR
    ════════════════════════════════════════════ -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center transition-transform group-hover:scale-105">
                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-slate-900">EduTech</span>
                </a>

                <!-- Nav links (desktop) -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="#features"  class="px-3 py-2 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg font-medium transition-all">Fonctionnalités</a>
                    <a href="#stats"     class="px-3 py-2 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg font-medium transition-all">Chiffres</a>
                    <a href="#testimonials" class="px-3 py-2 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg font-medium transition-all">Témoignages</a>
                </div>

                <!-- CTAs -->
                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                           class="px-4 py-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Mon tableau de bord
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-sm hover:shadow-md">
                            S'inscrire
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ════════════════════════════════════════════
         HERO — Background image + overlay
    ════════════════════════════════════════════ -->
    <section class="relative pt-32 pb-24 px-4 sm:px-6 lg:px-8 overflow-hidden min-h-[680px] flex items-center">

        <!-- ① Image de fond -->
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1600&q=85&fit=crop"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover object-center">

        <!-- ② Overlay dégradé : fort à gauche (lisibilité texte) → léger à droite (photo visible) -->
        <div class="absolute inset-0"
             style="background: linear-gradient(
                 105deg,
                 rgba(15,23,42,0.88) 0%,
                 rgba(15,23,42,0.72) 45%,
                 rgba(15,23,42,0.35) 75%,
                 rgba(15,23,42,0.15) 100%
             );"></div>

        <!-- ③ Légère vignette en bas pour la transition douce vers la section suivante -->
        <div class="absolute bottom-0 left-0 right-0 h-24"
             style="background: linear-gradient(to bottom, transparent, rgba(248,250,252,0.6));"></div>

        <!-- ④ Contenu principal (z-10 pour passer au-dessus des overlays) -->
        <div class="relative z-10 max-w-7xl mx-auto w-full">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- Colonne gauche — Texte & CTA -->
                <div class="animate-fade-in">

                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5
                                bg-white/10 border border-white/20 backdrop-blur-sm
                                rounded-full text-white/90 text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                        Plateforme #1 en Afrique francophone
                    </div>

                    <!-- Titre -->
                    <h1 class="text-5xl sm:text-6xl font-extrabold leading-tight mb-6 text-white drop-shadow-md">
                        Démocratiser
                        <span class="block bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                            l'éducation
                        </span>
                        en Afrique
                    </h1>

                    <!-- Sous-titre -->
                    <p class="text-lg text-white/75 leading-relaxed mb-8 max-w-lg">
                        Accédez à des cours de qualité dispensés par des experts, apprenez à votre rythme et obtenez des certifications reconnues par les entreprises.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-10">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-2 px-7 py-3.5
                                  bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold
                                  rounded-xl transition-all shadow-lg shadow-indigo-900/40 hover:shadow-indigo-500/40">
                            Commencer gratuitement
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <a href="#features"
                           class="inline-flex items-center justify-center gap-2 px-7 py-3.5
                                  bg-white/10 hover:bg-white/20 text-white text-sm font-semibold
                                  rounded-xl border border-white/25 backdrop-blur-sm transition-all">
                            <svg class="h-4 w-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            En savoir plus
                        </a>
                    </div>

                    <!-- Social proof -->
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-2">
                            @foreach(['A','M','K','F','O'] as $initial)
                            <div class="w-8 h-8 rounded-full border-2 border-white/30
                                        bg-gradient-to-br from-indigo-400 to-purple-500
                                        flex items-center justify-center text-white text-xs font-bold">
                                {{ $initial }}
                            </div>
                            @endforeach
                        </div>
                        <div>
                            <div class="flex items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                <svg class="h-3.5 w-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                @endfor
                            </div>
                            <p class="text-xs text-white/60 mt-0.5">
                                <strong class="text-white/90">1 000+</strong> étudiants actifs
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite — Cartes flottantes (visibles sur la photo) -->
                <div class="relative hidden lg:block" aria-hidden="true">

                    <!-- Carte principale -->
                    <div class="relative z-10 bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl border border-white/60 p-6 float-slow">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Introduction à Python</p>
                                <p class="text-xs text-slate-400">Par Kofi Mensah</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="flex justify-between text-xs text-slate-500 mb-1.5">
                                <span>Progression</span>
                                <span class="font-semibold text-indigo-600">72%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width:72%"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-semibold rounded-full border border-emerald-100">
                                En cours
                            </span>
                            <span class="text-xs text-slate-400">12/17 leçons</span>
                        </div>
                    </div>

                    <!-- Badge certificat -->
                    <div class="absolute -top-4 -right-4 z-20 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl border border-white/60 p-4 float-mid">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                                <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">Certificat obtenu</p>
                                <p class="text-[10px] text-slate-400">Design Web</p>
                            </div>
                        </div>
                    </div>

                    <!-- Notification inscription -->
                    <div class="absolute -bottom-4 -left-4 z-20 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl border border-white/60 p-4 float-fast">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">Nouveau cours</p>
                                <p class="text-[10px] text-emerald-600">+47 inscrits ce mois</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════
         PHOTO SLIDER
    ════════════════════════════════════════════ -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- En-tête -->
            <div class="text-center mb-10">
                <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full mb-4">
                    L'éducation en action
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3">
                    L'apprentissage au cœur de l'Afrique
                </h2>
                <p class="text-slate-500 text-base max-w-xl mx-auto">
                    Des visages, des lieux, des histoires — la réalité de l'éducation numérique sur notre continent.
                </p>
            </div>

            <!-- Slider -->
            <div class="relative rounded-3xl overflow-hidden shadow-2xl group" id="edu-slider">

                <!-- Track -->
                <div class="flex transition-transform duration-700 ease-in-out will-change-transform"
                     id="slider-track" style="transform: translateX(0%);">

                    <!-- Slide 1 — Technologie & jeunesse africaine -->
                    <div class="min-w-full relative" style="height:480px;">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1400&q=80&fit=crop"
                             alt="Étudiants africains avec des tablettes numériques"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-7 sm:p-10 text-white">
                            <span class="inline-block px-3 py-1 bg-indigo-600 rounded-full text-xs font-bold mb-3 tracking-wide uppercase">
                                Technologie &amp; Éducation
                            </span>
                            <h3 class="text-xl sm:text-3xl font-extrabold mb-2">Des étudiants connectés à l'avenir</h3>
                            <p class="text-white/75 text-sm sm:text-base max-w-xl">
                                Des milliers de jeunes africains accèdent à une éducation de qualité grâce au numérique.
                            </p>
                        </div>
                    </div>

                    <!-- Slide 2 — E-learning sur laptop -->
                    <div class="min-w-full relative" style="height:480px;">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1400&q=80&fit=crop"
                             alt="Apprentissage en ligne sur ordinateur portable"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-7 sm:p-10 text-white">
                            <span class="inline-block px-3 py-1 bg-emerald-600 rounded-full text-xs font-bold mb-3 tracking-wide uppercase">
                                E-Learning
                            </span>
                            <h3 class="text-xl sm:text-3xl font-extrabold mb-2">Apprendre depuis chez soi, à son rythme</h3>
                            <p class="text-white/75 text-sm sm:text-base max-w-xl">
                                La flexibilité du numérique permet à chacun de se former selon ses contraintes et ses ambitions.
                            </p>
                        </div>
                    </div>

                    <!-- Slide 3 — Bibliothèque / ressources -->
                    <div class="min-w-full relative" style="height:480px;">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1400&q=80&fit=crop"
                             alt="Étudiants qui étudient ensemble dans une bibliothèque"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-7 sm:p-10 text-white">
                            <span class="inline-block px-3 py-1 bg-amber-500 rounded-full text-xs font-bold mb-3 tracking-wide uppercase">
                                Savoir &amp; Ressources
                            </span>
                            <h3 class="text-xl sm:text-3xl font-extrabold mb-2">Des ressources pédagogiques riches et variées</h3>
                            <p class="text-white/75 text-sm sm:text-base max-w-xl">
                                Vidéos, PDF, quiz interactifs — tous les formats pour un apprentissage complet et engageant.
                            </p>
                        </div>
                    </div>

                    <!-- Slide 4 — Mobile / smartphone -->
                    <div class="min-w-full relative" style="height:480px;">
                        <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=1400&q=80&fit=crop"
                             alt="Cours sur smartphone en Afrique"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-7 sm:p-10 text-white">
                            <span class="inline-block px-3 py-1 bg-purple-600 rounded-full text-xs font-bold mb-3 tracking-wide uppercase">
                                Mobile First
                            </span>
                            <h3 class="text-xl sm:text-3xl font-extrabold mb-2">Conçu pour le smartphone africain</h3>
                            <p class="text-white/75 text-sm sm:text-base max-w-xl">
                                Optimisé pour les connexions 3G/4G, EduTech fonctionne parfaitement sur tous les téléphones.
                            </p>
                        </div>
                    </div>

                    <!-- Slide 5 — Contexte guinéen -->
                    <div class="min-w-full relative" style="height:480px;">
                        <img src="https://images.unsplash.com/photo-1594608661623-aa0bd3a69d98?w=1400&q=80&fit=crop"
                             alt="Élèves guinéens en salle de classe"
                             class="w-full h-full object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-7 sm:p-10 text-white">
                            <span class="inline-block px-3 py-1 bg-green-600 rounded-full text-xs font-bold mb-3 tracking-wide uppercase">
                                Guinée — Conakry
                            </span>
                            <h3 class="text-xl sm:text-3xl font-extrabold mb-2">L'avenir de la Guinée passe par l'éducation</h3>
                            <p class="text-white/75 text-sm sm:text-base max-w-xl">
                                De Conakry à Kankan, EduTech accompagne chaque étudiant guinéen vers l'excellence numérique.
                            </p>
                        </div>
                    </div>

                </div><!-- /track -->

                <!-- Flèche précédente -->
                <button onclick="sliderPrev()" aria-label="Diapositive précédente"
                        class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11
                               bg-white/20 hover:bg-white/40 backdrop-blur-sm border border-white/30
                               rounded-full flex items-center justify-center text-white
                               opacity-0 group-hover:opacity-100 transition-all duration-200
                               focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Flèche suivante -->
                <button onclick="sliderNext()" aria-label="Diapositive suivante"
                        class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11
                               bg-white/20 hover:bg-white/40 backdrop-blur-sm border border-white/30
                               rounded-full flex items-center justify-center text-white
                               opacity-0 group-hover:opacity-100 transition-all duration-200
                               focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <!-- Indicateurs (pastilles) -->
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2" id="slider-dots">
                    @for($i = 0; $i < 5; $i++)
                    <button onclick="sliderGoTo({{ $i }})"
                            aria-label="Aller à la diapositive {{ $i + 1 }}"
                            class="slider-dot h-2 rounded-full bg-white transition-all duration-300 focus:outline-none"
                            style="{{ $i === 0 ? 'width:24px;opacity:1' : 'width:8px;opacity:0.45' }}">
                    </button>
                    @endfor
                </div>

                <!-- Compteur -->
                <div class="absolute top-5 right-5 z-20 px-3 py-1 bg-black/30 backdrop-blur-sm rounded-full text-white text-xs font-semibold">
                    <span id="slider-current">1</span> / 5
                </div>

            </div><!-- /slider -->
        </div>
    </section>

    <script>
    (function () {
        var current = 0;
        var total   = 5;
        var timer   = null;
        var track   = document.getElementById('slider-track');
        var dots    = document.querySelectorAll('.slider-dot');
        var counter = document.getElementById('slider-current');

        function goTo(n) {
            current = (n + total) % total;
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            dots.forEach(function (d, i) {
                d.style.width   = i === current ? '24px' : '8px';
                d.style.opacity = i === current ? '1'    : '0.45';
            });
            if (counter) counter.textContent = current + 1;
        }

        window.sliderNext  = function () { goTo(current + 1); resetTimer(); };
        window.sliderPrev  = function () { goTo(current - 1); resetTimer(); };
        window.sliderGoTo  = function (i) { goTo(i); resetTimer(); };

        function resetTimer() {
            clearInterval(timer);
            timer = setInterval(window.sliderNext, 5000);
        }

        /* Swipe tactile */
        var touchStartX = 0;
        var slider = document.getElementById('edu-slider');
        slider.addEventListener('touchstart', function (e) { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
        slider.addEventListener('touchend', function (e) {
            var dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 50) { dx < 0 ? window.sliderNext() : window.sliderPrev(); }
        }, { passive: true });

        resetTimer();
    })();
    </script>

    <!-- ════════════════════════════════════════════
         STATS
    ════════════════════════════════════════════ -->
    <section id="stats" class="py-16 bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
                @foreach([
                    ['val' => '1 000+', 'label' => 'Étudiants actifs'],
                    ['val' => '50+',    'label' => 'Cours disponibles'],
                    ['val' => '20+',    'label' => 'Enseignants experts'],
                    ['val' => '15',     'label' => 'Pays africains'],
                ] as $stat)
                <div>
                    <div class="text-4xl font-extrabold mb-1">{{ $stat['val'] }}</div>
                    <div class="text-indigo-200 text-sm">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════
         FEATURES
    ════════════════════════════════════════════ -->
    <section id="features" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full mb-4">
                    Pourquoi EduTech ?
                </span>
                <h2 class="text-4xl font-extrabold text-slate-900 mb-4">
                    Une plateforme pensée pour l'Afrique
                </h2>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto">
                    Chaque fonctionnalité a été conçue pour répondre aux besoins spécifiques des apprenants africains.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    [
                        'icon_bg'    => 'bg-indigo-100',
                        'icon_color' => 'text-indigo-600',
                        'icon_path'  => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
                        'title'      => 'Optimisé Mobile',
                        'desc'       => 'Interface fluide sur tous les appareils. Apprenez sur votre smartphone même avec une connexion 3G limitée.',
                    ],
                    [
                        'icon_bg'    => 'bg-amber-100',
                        'icon_color' => 'text-amber-600',
                        'icon_path'  => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
                        'title'      => 'Certificats Vérifiables',
                        'desc'       => 'Obtenez des certificats avec code QR vérifiable à la fin de chaque cours. Reconnus par les employeurs.',
                    ],
                    [
                        'icon_bg'    => 'bg-emerald-100',
                        'icon_color' => 'text-emerald-600',
                        'icon_path'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                        'title'      => 'Experts Africains',
                        'desc'       => 'Apprenez avec des enseignants qualifiés qui comprennent vos défis et parlent votre langue.',
                    ],
                    [
                        'icon_bg'    => 'bg-purple-100',
                        'icon_color' => 'text-purple-600',
                        'icon_path'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        'title'      => 'Suivi de Progression',
                        'desc'       => 'Suivez votre progression en temps réel avec des graphiques détaillés et des indicateurs de performance.',
                    ],
                    [
                        'icon_bg'    => 'bg-blue-100',
                        'icon_color' => 'text-blue-600',
                        'icon_path'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                        'title'      => 'Quiz Interactifs',
                        'desc'       => 'Testez vos connaissances avec des quiz interactifs et consultez votre historique de résultats.',
                    ],
                    [
                        'icon_bg'    => 'bg-red-100',
                        'icon_color' => 'text-red-600',
                        'icon_path'  => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064',
                        'title'      => 'Multilingue',
                        'desc'       => 'Cours disponibles en Français, Anglais, Arabe, Wolof et Swahili pour toucher toute l\'Afrique.',
                    ],
                ] as $feature)
                <div class="feature-card bg-white rounded-2xl p-6 border border-slate-100 shadow-card hover:shadow-card-md transition-all duration-200 hover:-translate-y-0.5">
                    <div class="feature-icon w-12 h-12 {{ $feature['icon_bg'] }} rounded-2xl flex items-center justify-center mb-5 transition-transform duration-200">
                        <svg class="h-6 w-6 {{ $feature['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon_path'] }}"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════
         TESTIMONIALS
    ════════════════════════════════════════════ -->
    <section id="testimonials" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full mb-4">
                    Témoignages
                </span>
                <h2 class="text-4xl font-extrabold text-slate-900 mb-4">Ce que disent nos étudiants</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['name' => 'Aminata Diallo', 'role' => 'Développeuse Web — Dakar', 'initial' => 'A', 'color' => 'from-indigo-400 to-purple-500', 'quote' => 'EduTech a transformé ma carrière. Les cours sont de haute qualité et les certificats sont vraiment reconnus par les employeurs locaux.'],
                    ['name' => 'Kwame Asante', 'role' => 'Data Analyst — Accra', 'initial' => 'K', 'color' => 'from-emerald-400 to-teal-500', 'quote' => 'La plateforme est intuitive et les cours sont bien structurés. J\'ai pu apprendre Python et décrocher mon premier emploi en data.'],
                    ['name' => 'Fatima Zahra', 'role' => 'Designer UX — Casablanca', 'initial' => 'F', 'color' => 'from-amber-400 to-orange-500', 'quote' => 'Accessible même avec une connexion lente. Le suivi de progression m\'a vraiment aidée à rester motivée jusqu\'à l\'obtention de mon certificat.'],
                ] as $t)
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                    <div class="flex gap-1 mb-4" aria-label="5 étoiles">
                        @for($i=0;$i<5;$i++)
                        <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed italic mb-5">"{{ $t['quote'] }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $t['color'] }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ $t['initial'] }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $t['name'] }}</p>
                            <p class="text-xs text-slate-400">{{ $t['role'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════
         CTA
    ════════════════════════════════════════════ -->
    <section class="py-24 bg-gradient-to-br from-indigo-600 to-purple-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" aria-hidden="true">
            <svg class="absolute inset-0 h-full w-full" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="cta-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern></defs>
                <rect width="100%" height="100%" fill="url(#cta-grid)"/>
            </svg>
        </div>
        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 leading-tight">
                Prêt à transformer<br>votre avenir ?
            </h2>
            <p class="text-indigo-200 text-lg mb-10 max-w-xl mx-auto">
                Rejoignez plus de 1 000 étudiants africains qui apprennent avec EduTech. Inscription gratuite, aucune carte bancaire requise.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-indigo-700 text-sm font-bold rounded-xl hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl">
                    Créer mon compte gratuitement
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white/10 text-white text-sm font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all backdrop-blur-sm">
                    J'ai déjà un compte
                </a>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════
         FOOTER
    ════════════════════════════════════════════ -->
    <footer class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <span class="text-base font-bold">EduTech</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        La plateforme d'apprentissage en ligne dédiée à l'Afrique francophone.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-slate-200">Plateforme</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('about') }}"   class="hover:text-white transition-colors">À propos</a></li>
                        <li><a href="{{ route('login') }}"   class="hover:text-white transition-colors">Cours</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Devenir enseignant</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-slate-200">Support</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('help') }}"    class="hover:text-white transition-colors">Centre d'aide</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                        <li><a href="{{ route('certificates.index.public') }}" class="hover:text-white transition-colors">Vérifier un certificat</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-slate-200">Légal</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">CGU</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Confidentialité</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Cookies</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-slate-500">&copy; {{ date('Y') }} EduTech by TechNova Solutions. Tous droits réservés.</p>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-xs text-slate-400">Tous les services opérationnels</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
