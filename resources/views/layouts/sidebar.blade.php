@props(['user' => null])

@php
    $user = $user ?? auth()->user();
    
    $sidebarItems = match($user?->role) {
        'admin' => [
            ['icon' => '📊', 'label' => 'Tableau de bord', 'route' => 'admin.dashboard'],
            ['icon' => '👥', 'label' => 'Utilisateurs', 'route' => 'admin.users.index'],
            ['icon' => '📂', 'label' => 'Catégories', 'route' => 'admin.categories.index'],
            ['icon' => '✅', 'label' => 'Validation Cours', 'route' => 'admin.courses.index', 'badge' => 'pending'],
            ['icon' => '👤', 'label' => 'Mon Profil', 'route' => 'profile.edit', 'divider' => true],
        ],
        'teacher' => [
            ['icon' => '📊', 'label' => 'Tableau de bord', 'route' => 'teacher.dashboard'],
            ['icon' => '📚', 'label' => 'Mes Cours', 'route' => 'teacher.courses.index'],
            ['icon' => '📝', 'label' => 'Quiz', 'route' => 'teacher.quizzes.index'],
            ['icon' => '📈', 'label' => 'Statistiques', 'route' => 'teacher.statistics.index'],
            ['icon' => '👤', 'label' => 'Mon Profil', 'route' => 'profile.edit', 'divider' => true],
        ],
        'student' => [
            ['icon' => '📊', 'label' => 'Tableau de bord', 'route' => 'student.dashboard'],
            ['icon' => '🎓', 'label' => 'Catalogue', 'route' => 'student.courses.index'],
            ['icon' => '📚', 'label' => 'Mes Cours', 'route' => 'student.enrollments.index'],
            ['icon' => '📊', 'label' => 'Ma Progression', 'route' => 'student.progress.index'],
            ['icon' => '🏆', 'label' => 'Certificats', 'route' => 'student.certificates.index'],
            ['icon' => '👤', 'label' => 'Mon Profil', 'route' => 'profile.edit', 'divider' => true],
        ],
        default => []
    };
@endphp

<aside {{ $attributes->merge(['class' => 'hidden lg:fixed lg:inset-y-16 lg:left-0 lg:z-40 lg:w-64 lg:overflow-y-auto lg:block lg:bg-slate-900 dark:lg:bg-slate-950 lg:text-white lg:border-r lg:border-slate-800 dark:lg:border-slate-900']) }}>
    <nav class="space-y-1 px-4 py-6">
        @foreach($sidebarItems as $item)
            @if(isset($item['divider']) && $item['divider'])
                <div class="my-4 border-t border-gray-700"></div>
            @endif
            
            <a href="{{ route($item['route']) }}"
               class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-colors
                   @if(request()->routeIs(str_replace('.index', '.*', $item['route'])))
                       bg-indigo-600 text-white
                   @else
                       text-slate-300 hover:bg-slate-800 hover:text-white
                   @endif">
                <div class="flex items-center gap-3">
                    <span class="text-lg">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </div>
                
                @if(isset($item['badge']) && $item['badge'] === 'pending')
                    @php
                        $pendingCount = \App\Models\Course::where('status', 'under_review')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                            {{ $pendingCount }}
                        </span>
                    @endif
                @endif
            </a>
        @endforeach
    </nav>

    <!-- Logout Button -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700 dark:border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-slate-300 hover:bg-red-900/30 hover:text-red-400 rounded-lg transition-colors text-sm font-medium">
                <span>🚪</span>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>
