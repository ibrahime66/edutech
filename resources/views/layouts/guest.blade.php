<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EduTech') }}</title>

        <!-- Inter Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">

        <div class="min-h-screen flex">

            <!-- Left — Branding Panel (hidden on mobile) -->
            <div class="hidden lg:flex lg:w-[52%] xl:w-[56%] bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 relative overflow-hidden flex-col justify-between p-12">

                <!-- Background pattern -->
                <div class="absolute inset-0 opacity-10" aria-hidden="true">
                    <svg class="absolute inset-0 h-full w-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                                <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#grid)"/>
                    </svg>
                </div>

                <!-- Decorative circles -->
                <div class="absolute top-0 right-0 -translate-y-1/4 translate-x-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl" aria-hidden="true"></div>
                <div class="absolute bottom-0 left-0 translate-y-1/4 -translate-x-1/4 w-72 h-72 bg-purple-400/20 rounded-full blur-3xl" aria-hidden="true"></div>

                <!-- Top brand -->
                <div class="relative z-10">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">EduTech</span>
                    </a>
                </div>

                <!-- Center content -->
                <div class="relative z-10">
                    <div class="mb-8">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/15 rounded-full text-white/90 text-xs font-medium mb-6 backdrop-blur-sm">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Plateforme d'apprentissage #1 en Afrique
                        </div>
                        <h1 class="text-4xl xl:text-5xl font-bold text-white leading-tight mb-4">
                            Démocratiser<br>
                            l'éducation<br>
                            <span class="text-indigo-200">en Afrique</span>
                        </h1>
                        <p class="text-indigo-200 text-lg leading-relaxed max-w-sm">
                            Accédez à des cours de qualité, apprenez à votre rythme et obtenez des certifications reconnues.
                        </p>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                            <div class="text-2xl font-bold text-white">1000+</div>
                            <div class="text-indigo-200 text-xs mt-0.5">Étudiants actifs</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                            <div class="text-2xl font-bold text-white">50+</div>
                            <div class="text-indigo-200 text-xs mt-0.5">Cours disponibles</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                            <div class="text-2xl font-bold text-white">15</div>
                            <div class="text-indigo-200 text-xs mt-0.5">Pays africains</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom testimonial -->
                <div class="relative z-10">
                    <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm">
                        <div class="flex gap-1 mb-3" aria-label="5 étoiles">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-white/90 text-sm italic leading-relaxed">
                            "EduTech a transformé ma carrière. Les cours sont de haute qualité et les certificats sont vraiment reconnus par les employeurs."
                        </p>
                        <div class="flex items-center gap-3 mt-4">
                            <div class="w-8 h-8 bg-indigo-400 rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
                            <div>
                                <div class="text-white text-sm font-medium">Aminata Diallo</div>
                                <div class="text-indigo-300 text-xs">Développeuse Web — Dakar, Sénégal</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right — Form Panel -->
            <div class="flex-1 flex flex-col justify-center items-center py-12 px-4 sm:px-8 lg:px-12 xl:px-16">

                <!-- Mobile logo -->
                <div class="lg:hidden mb-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-slate-900">EduTech</span>
                    </a>
                </div>

                <!-- Form card -->
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>

        </div>

    </body>
</html>
