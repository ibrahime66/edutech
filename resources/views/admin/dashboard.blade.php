<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Tableau de bord</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Vue d'ensemble de la plateforme EduTech</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Mis à jour {{ now()->format('d/m/Y à H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <!-- Utilisateurs -->
                <div class="card-hover p-6 animate-fade-in" style="animation-delay: 0ms">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Utilisateurs</p>
                            <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1.5">{{ number_format($stats['total_users']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                <span class="text-indigo-600 font-medium">{{ $stats['total_teachers'] }}</span> enseignants •
                                <span class="text-emerald-600 font-medium">{{ $stats['total_students'] }}</span> étudiants
                            </p>
                        </div>
                        <div class="w-11 h-11 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Cours -->
                <div class="card-hover p-6 animate-fade-in" style="animation-delay: 80ms">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Cours</p>
                            <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1.5">{{ number_format($stats['total_courses']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                <span class="text-emerald-600 font-medium">{{ $stats['published_courses'] }}</span> publiés
                            </p>
                        </div>
                        <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- En attente -->
                <div class="card-hover p-6 animate-fade-in" style="animation-delay: 160ms">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">En attente</p>
                            <p class="text-3xl font-bold {{ $stats['pending_courses'] > 0 ? 'text-amber-600' : 'text-slate-900 dark:text-white' }} mt-1.5">
                                {{ number_format($stats['pending_courses']) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Cours à valider</p>
                        </div>
                        <div class="w-11 h-11 bg-amber-50 dark:bg-amber-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Inscriptions -->
                <div class="card-hover p-6 animate-fade-in" style="animation-delay: 240ms">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Inscriptions</p>
                            <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1.5">{{ number_format($stats['total_enrollments']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Total inscriptions</p>
                        </div>
                        <div class="w-11 h-11 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <!-- Users Growth -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Croissance des utilisateurs</h3>
                            <p class="text-xs text-slate-400 mt-0.5">6 derniers mois</p>
                        </div>
                        <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 200px;">
                            <canvas id="usersChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Courses by Status -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours par statut</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Répartition actuelle</p>
                        </div>
                        <div class="w-8 h-8 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 200px;">
                            <canvas id="coursesStatusChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Courses by Category -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours par catégorie</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Distribution des cours publiés</p>
                    </div>
                    <div class="w-8 h-8 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 220px;">
                        <canvas id="coursesCategoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Pending + Recent Users -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <!-- Pending Courses -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours en attente</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Validation requise</p>
                        </div>
                        @if($stats['pending_courses'] > 5)
                            <a href="{{ route('admin.courses.index') }}"
                               class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                                Voir tous ({{ $stats['pending_courses'] }})
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($pendingCourses->count() > 0)
                            <div class="space-y-3">
                                @foreach($pendingCourses as $course)
                                    <div class="flex items-start gap-3 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800 rounded-xl">
                                        <div class="flex-shrink-0 w-9 h-9 bg-amber-100 dark:bg-amber-900/40 rounded-lg flex items-center justify-center mt-0.5">
                                            <svg class="h-4 w-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ Str::limit($course->title, 40) }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                Par <span class="font-medium">{{ $course->teacher->name }}</span> •
                                                {{ $course->category->name }}
                                            </p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ $course->updated_at->diffForHumans() }}</p>
                                        </div>
                                        <a href="{{ route('admin.courses.review', $course) }}"
                                           class="flex-shrink-0 inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                                            Valider
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon bg-emerald-50 dark:bg-emerald-900/30 mx-auto">
                                    <svg class="h-7 w-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Tout est à jour</p>
                                <p class="text-xs text-slate-400 mt-1">Aucun cours en attente de validation</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Nouveaux utilisateurs</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Dernières inscriptions</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}"
                           class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                            Voir tous
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            @foreach($recentUsers as $user)
                                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                    <img src="{{ $user->avatar_url }}"
                                         alt="{{ $user->name }}"
                                         class="h-9 w-9 rounded-full object-cover flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="badge
                                        @if($user->role === 'admin') badge-purple
                                        @elseif($user->role === 'teacher') badge-info
                                        @else badge-success @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Actions rapides</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <a href="{{ route('admin.users.index') }}"
                           class="group flex items-center gap-3 p-4 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-indigo-200 dark:hover:border-indigo-700 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all duration-200">
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/40 group-hover:bg-indigo-200 dark:group-hover:bg-indigo-900/60 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Gérer les utilisateurs</p>
                                <p class="text-xs text-slate-400">{{ $stats['total_users'] }} comptes</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.categories.index') }}"
                           class="group flex items-center gap-3 p-4 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-emerald-200 dark:hover:border-emerald-700 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 transition-all duration-200">
                            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/40 group-hover:bg-emerald-200 dark:group-hover:bg-emerald-900/60 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Gérer les catégories</p>
                                <p class="text-xs text-slate-400">Organiser le contenu</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.courses.index') }}"
                           class="group flex items-center gap-3 p-4 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-purple-200 dark:hover:border-purple-700 hover:bg-purple-50 dark:hover:bg-purple-900/30 transition-all duration-200">
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/40 group-hover:bg-purple-200 dark:group-hover:bg-purple-900/60 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Valider les cours</p>
                                <p class="text-xs text-slate-400">
                                    @if($stats['pending_courses'] > 0)
                                        <span class="text-amber-600 font-semibold">{{ $stats['pending_courses'] }} en attente</span>
                                    @else
                                        Aucun en attente
                                    @endif
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size   = 12;

        function getChartDefaults() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                color:      isDark ? '#94a3b8' : '#64748b',
                tooltipBg:  isDark ? '#1e293b' : '#0f172a',
                gridColor:  isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.04)',
            };
        }

        Chart.defaults.color = getChartDefaults().color;

        const colors = {
            primary: '#4f46e5',
            success: '#059669',
            warning: '#d97706',
            danger:  '#dc2626',
            info:    '#2563eb',
            slate:   '#94a3b8',
        };

        const charts = {};

        function buildCharts() {
            const { color, tooltipBg, gridColor } = getChartDefaults();
            Chart.defaults.color = color;

            // Destroy existing charts before rebuild
            Object.values(charts).forEach(c => c?.destroy());

            // ── Users Growth Line Chart ──────────────────────────────
            const usersCtx = document.getElementById('usersChart');
            if (usersCtx) {
                const data = @json($usersByMonth);
                charts.users = new Chart(usersCtx, {
                    type: 'line',
                    data: {
                        labels: data.labels || [],
                        datasets: [{
                            label: 'Nouveaux utilisateurs',
                            data: data.data || [],
                            borderColor: colors.primary,
                            backgroundColor: 'rgba(79,70,229,0.08)',
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: colors.primary,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 6,
                            tension: 0.4,
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: tooltipBg,
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false,
                                titleColor: '#94a3b8',
                                bodyColor: '#f8fafc',
                                bodyFont: { size: 13, weight: '600' },
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, precision: 0, color },
                                grid: { color: gridColor },
                                border: { dash: [4,4] },
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color },
                            }
                        },
                        interaction: { intersect: false, mode: 'index' },
                    }
                });
            }

            // ── Courses Status Doughnut ──────────────────────────────
            const statusCtx = document.getElementById('coursesStatusChart');
            if (statusCtx) {
                const d = @json($coursesByStatus);
                const statusData = [d.published||0, d.under_review||0, d.draft||0, d.rejected||0];
                if (statusData.some(v => v > 0)) {
                    charts.status = new Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Publiés', 'En révision', 'Brouillons', 'Rejetés'],
                            datasets: [{
                                data: statusData,
                                backgroundColor: [colors.success, colors.warning, colors.slate, colors.danger],
                                borderWidth: 2,
                                borderColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                                hoverOffset: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 12 }, color }
                                },
                                tooltip: {
                                    backgroundColor: tooltipBg,
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: ctx => {
                                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                            const pct   = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                                            return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }

            // ── Courses by Category Bar ──────────────────────────────
            const catCtx = document.getElementById('coursesCategoryChart');
            if (catCtx) {
                const cats = @json($coursesByCategory);
                if (cats && cats.length > 0) {
                    charts.category = new Chart(catCtx, {
                        type: 'bar',
                        data: {
                            labels: cats.map(c => c.name),
                            datasets: [{
                                label: 'Cours',
                                data: cats.map(c => c.courses_count || 0),
                                backgroundColor: 'rgba(79,70,229,0.12)',
                                borderColor: colors.primary,
                                borderWidth: 1.5,
                                borderRadius: 6,
                                hoverBackgroundColor: 'rgba(79,70,229,0.25)',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: { backgroundColor: tooltipBg, padding: 10, cornerRadius: 8, displayColors: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: 1, precision: 0, color },
                                    grid: { color: gridColor },
                                    border: { dash: [4,4] },
                                },
                                x: { grid: { display: false }, ticks: { color } }
                            }
                        }
                    });
                }
            }
        }

        buildCharts();

        // Rebuild charts on dark mode toggle
        const observer = new MutationObserver(() => buildCharts());
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    </script>
    @endpush
</x-app-layout>
