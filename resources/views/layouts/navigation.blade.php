<nav x-data="{ open: false }" class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 shadow-sm sticky top-0 z-40 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left: Logo + Nav Links -->
            <div class="flex items-center gap-1">

                <!-- Logo -->
                <div class="shrink-0 flex items-center mr-4">
                    @auth
                        @php $dashboardRoute = (Auth::user()->role ?? 'student') . '.dashboard'; @endphp
                        <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-2.5 group">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center transition-transform group-hover:scale-105">
                                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                            </div>
                            <span class="text-base font-bold text-slate-900 dark:text-white">EduTech</span>
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center transition-transform group-hover:scale-105">
                                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                            </div>
                            <span class="text-base font-bold text-slate-900 dark:text-white">EduTech</span>
                        </a>
                    @endauth
                </div>

                <!-- Desktop Navigation Links -->
                @auth
                <div class="hidden sm:flex items-center gap-1">
                    @php $role = Auth::user()->role ?? 'student'; @endphp

                    <x-nav-link :href="route($role . '.dashboard')" :active="request()->routeIs($role . '.dashboard')">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Tableau de bord
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')

                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            Utilisateurs
                        </x-nav-link>

                        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Catégories
                        </x-nav-link>

                        <x-nav-link :href="route('admin.courses.index')" :active="request()->routeIs('admin.courses.*')" class="relative">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Validation Cours
                            @php $pendingCount = \Illuminate\Support\Facades\Cache::remember('admin_pending_courses_count', 60, fn() => \App\Models\Course::where('status', 'under_review')->count()); @endphp
                            @if($pendingCount > 0)
                                <span class="inline-flex items-center justify-center h-4 min-w-4 px-1 text-[10px] font-bold text-white bg-red-500 rounded-full leading-none">
                                    {{ $pendingCount > 9 ? '9+' : $pendingCount }}
                                </span>
                            @endif
                        </x-nav-link>

                    @elseif(Auth::user()->role === 'teacher')

                        <x-nav-link :href="route('teacher.courses.index')" :active="request()->routeIs('teacher.courses.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Mes Cours
                        </x-nav-link>

                        <x-nav-link :href="route('teacher.quizzes.index')" :active="request()->routeIs('teacher.quizzes.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            Quiz
                        </x-nav-link>

                        <x-nav-link :href="route('teacher.statistics.index')" :active="request()->routeIs('teacher.statistics.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Statistiques
                        </x-nav-link>

                    @elseif(Auth::user()->role === 'student')

                        <x-nav-link :href="route('student.courses.index')" :active="request()->routeIs('student.courses.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            Catalogue
                        </x-nav-link>

                        <x-nav-link :href="route('student.enrollments.index')" :active="request()->routeIs('student.enrollments.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                            Mes Cours
                        </x-nav-link>

                        <x-nav-link :href="route('student.progress.index')" :active="request()->routeIs('student.progress.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Progression
                        </x-nav-link>

                        <x-nav-link :href="route('student.certificates.index')" :active="request()->routeIs('student.certificates.*')">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                            Certificats
                        </x-nav-link>

                    @endif
                </div>
                @endauth
            </div>

            <!-- Right: Dark Toggle + Notifications + User Dropdown -->
            @auth
            <div class="hidden sm:flex items-center gap-2">

                <!-- Dark mode toggle — disponible sur toutes les pages -->
                <button onclick="darkModeToggle()"
                        class="flex items-center justify-center w-9 h-9 text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-slate-800 rounded-lg transition-all duration-150"
                        aria-label="Basculer le mode sombre">
                    <!-- Soleil — visible en dark mode -->
                    <svg class="h-5 w-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <!-- Lune — visible en light mode -->
                    <svg class="h-5 w-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                {{-- Cloche de notifications (admin + teacher) --}}
                @if(in_array(Auth::user()->role, ['admin', 'teacher']))
                    @php
                        $unreadNotifs = Auth::user()->unreadNotifications->take(8);
                        $unreadCount  = $unreadNotifs->count();
                    @endphp
                    <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                        <button @click="open = !open"
                                class="relative flex items-center justify-center w-9 h-9 text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-slate-800 rounded-lg transition-all duration-150"
                                aria-label="Notifications">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-white text-[9px] font-bold leading-none ring-2 ring-white">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                             class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-900 rounded-2xl shadow-card-xl border border-slate-100 dark:border-slate-700 z-50 overflow-hidden"
                             style="display:none;">

                            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">Notifications</span>
                                    @if($unreadCount > 0)
                                        <span class="badge badge-primary">{{ $unreadCount }}</span>
                                    @endif
                                </div>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.markAllRead') }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                                            Tout lire
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="divide-y divide-slate-50 dark:divide-slate-800 max-h-72 overflow-y-auto">
                                @forelse($unreadNotifs as $notif)
                                    @php
                                        $data   = $notif->data;
                                        $action = $data['action'] ?? '';
                                        $iconBg = match($action) {
                                            'course_approved'  => 'bg-emerald-100 dark:bg-emerald-900/40',
                                            'course_rejected'  => 'bg-red-100 dark:bg-red-900/40',
                                            'course_submitted' => 'bg-amber-100 dark:bg-amber-900/40',
                                            'student_enrolled' => 'bg-indigo-100 dark:bg-indigo-900/40',
                                            default            => 'bg-slate-100 dark:bg-slate-700',
                                        };
                                        $iconColor = match($action) {
                                            'course_approved'  => 'text-emerald-600',
                                            'course_rejected'  => 'text-red-600',
                                            'course_submitted' => 'text-amber-600',
                                            'student_enrolled' => 'text-indigo-600',
                                            default            => 'text-slate-600',
                                        };
                                        $message = match($action) {
                                            'course_approved'  => 'Cours approuvé : ' . ($data['course_title'] ?? ''),
                                            'course_rejected'  => 'Cours rejeté : ' . ($data['course_title'] ?? ''),
                                            'course_submitted' => 'Cours à valider : ' . ($data['course_title'] ?? ''),
                                            'student_enrolled' => ($data['student_name'] ?? 'Un étudiant') . ' s\'est inscrit à ' . ($data['course_title'] ?? ''),
                                            default            => $data['course_title'] ?? 'Nouvelle notification',
                                        };
                                    @endphp
                                    <div class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                                        <div class="flex-shrink-0 w-8 h-8 {{ $iconBg }} rounded-lg flex items-center justify-center mt-0.5">
                                            @if($action === 'course_approved')
                                                <svg class="h-4 w-4 {{ $iconColor }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            @elseif($action === 'course_rejected')
                                                <svg class="h-4 w-4 {{ $iconColor }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                            @elseif($action === 'student_enrolled')
                                                <svg class="h-4 w-4 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            @else
                                                <svg class="h-4 w-4 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-slate-700 dark:text-slate-300 leading-snug">{{ $message }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ $notif->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center mx-auto mb-3">
                                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">Aucune nouvelle notification</p>
                                    </div>
                                @endforelse
                            </div>

                            @if($unreadCount > 8)
                                <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border-t border-slate-100 dark:border-slate-700 text-center">
                                    <span class="text-xs text-slate-500 dark:text-slate-400">+{{ $unreadCount - 8 }} autre{{ $unreadCount - 8 > 1 ? 's' : '' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- User dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                            <img src="{{ Auth::user()->avatar_url }}"
                                 alt="{{ Auth::user()->name }}"
                                 class="h-7 w-7 rounded-full object-cover ring-2 ring-white">
                            <span class="max-w-28 truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                            <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5 truncate">{{ Auth::user()->email }}</div>
                            <div class="mt-1.5">
                                <span class="badge
                                    @if(Auth::user()->role === 'admin') badge-purple
                                    @elseif(Auth::user()->role === 'teacher') badge-info
                                    @else badge-success @endif">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </div>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Mon Profil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Déconnexion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            <!-- Hamburger (mobile) -->
            @auth
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open"
                        class="flex items-center justify-center w-9 h-9 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        :aria-expanded="open.toString()"
                        aria-label="Menu principal">
                    <svg :class="{'hidden': open}" class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg :class="{'hidden': !open}" class="hidden h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endauth

        </div>
    </div>

    <!-- Mobile menu -->
    @auth
    <div :class="{'block': open, 'hidden': !open}"
         class="hidden sm:hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 transition-colors duration-300">
        <div class="px-4 pt-3 pb-2 space-y-1">
            @php $role = Auth::user()->role ?? 'student'; @endphp

            <x-responsive-nav-link :href="route($role . '.dashboard')" :active="request()->routeIs($role . '.dashboard')">
                Tableau de bord
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    Utilisateurs
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    Catégories
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.courses.index')" :active="request()->routeIs('admin.courses.*')">
                    Validation Cours
                </x-responsive-nav-link>
            @elseif(Auth::user()->role === 'teacher')
                <x-responsive-nav-link :href="route('teacher.courses.index')" :active="request()->routeIs('teacher.courses.*')">
                    Mes Cours
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('teacher.quizzes.index')" :active="request()->routeIs('teacher.quizzes.*')">
                    Quiz
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('teacher.statistics.index')" :active="request()->routeIs('teacher.statistics.*')">
                    Statistiques
                </x-responsive-nav-link>
            @elseif(Auth::user()->role === 'student')
                <x-responsive-nav-link :href="route('student.courses.index')" :active="request()->routeIs('student.courses.*')">
                    Catalogue
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('student.enrollments.index')" :active="request()->routeIs('student.enrollments.*')">
                    Mes Cours
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('student.progress.index')" :active="request()->routeIs('student.progress.*')">
                    Progression
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('student.certificates.index')" :active="request()->routeIs('student.certificates.*')">
                    Certificats
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Mobile user section -->
        <div class="border-t border-slate-100 dark:border-slate-800 px-4 py-4">
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ Auth::user()->avatar_url }}"
                     alt="{{ Auth::user()->name }}"
                     class="h-10 w-10 rounded-full object-cover">
                <div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Mon Profil
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        Déconnexion
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
    @endauth

</nav>
