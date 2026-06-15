<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mes Statistiques</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Analyse de vos cours et étudiants</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- KPI globaux -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                @foreach([
                    ['label' => 'Mes Cours',       'value' => $globalStats['total_courses'],      'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50 dark:bg-indigo-900/30'],
                    ['label' => 'Publiés',          'value' => $globalStats['published_courses'],  'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/30'],
                    ['label' => 'Étudiants',        'value' => $globalStats['total_students'],     'color' => 'text-blue-600',    'bg' => 'bg-blue-50 dark:bg-blue-900/30'],
                    ['label' => 'Inscriptions',     'value' => $globalStats['total_enrollments'],  'color' => 'text-amber-600',   'bg' => 'bg-amber-50 dark:bg-amber-900/30'],
                    ['label' => 'Complétion Moy.',  'value' => $globalStats['average_completion'] . '%', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50 dark:bg-purple-900/30'],
                ] as $stat)
                    <div class="card p-4 text-center animate-fade-in">
                        <div class="w-10 h-10 {{ $stat['bg'] }} rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="h-5 w-5 {{ $stat['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Graphiques -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Inscriptions (6 derniers mois)</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 180px;">
                            <canvas id="enrollmentsChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Top 5 Cours par Progression</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 180px;">
                            <canvas id="coursesProgressChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top étudiants -->
            @if($topStudents->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Top 5 Étudiants les Plus Actifs</h3>
                    </div>
                    <div class="card-body space-y-2">
                        @foreach($topStudents as $index => $student)
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                <span class="text-base font-bold text-slate-400 w-6 text-center">{{ $index + 1 }}</span>
                                <img src="{{ $student['user']->avatar_url }}"
                                     alt="{{ $student['user']->name }}"
                                     class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $student['user']->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $student['user']->email }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-semibold text-indigo-600">{{ $student['completed_lessons'] }} leçons</p>
                                    <p class="text-xs text-slate-400">{{ gmdate('H:i', $student['total_time']) }} visionnage</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Liste des cours avec stats -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mes Cours — Détails</h3>
                </div>
                <div class="card-body">
                    @if($coursesStats->count() > 0)
                        <div class="space-y-4">
                            @foreach($coursesStats as $courseStats)
                                @php $course = $courseStats['course']; @endphp
                                <div class="flex items-start gap-4 p-4 border border-slate-100 dark:border-slate-700 rounded-xl hover:border-indigo-200 dark:hover:border-indigo-700 hover:shadow-card-md transition-all duration-200">

                                    <div class="flex-shrink-0 w-24 h-16 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700">
                                        <img src="{{ $course->thumbnail_url }}"
                                             alt="{{ $course->title }}"
                                             class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3 mb-1">
                                            <div>
                                                <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $course->title }}</h4>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $course->category->name }}</p>
                                            </div>
                                            <span class="badge flex-shrink-0
                                                @if($course->status === 'published') badge-success
                                                @elseif($course->status === 'under_review') badge-warning
                                                @else badge-neutral @endif">
                                                @if($course->status === 'published') Publié
                                                @elseif($course->status === 'under_review') En révision
                                                @else Brouillon @endif
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-3 gap-3 my-3">
                                            <div>
                                                <p class="text-xs text-slate-400">Étudiants</p>
                                                <p class="text-base font-bold text-slate-900 dark:text-white">{{ $courseStats['total_students'] }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-slate-400">Progression moy.</p>
                                                <p class="text-base font-bold text-indigo-600">{{ $courseStats['average_progress'] }}%</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-slate-400">Ont terminé</p>
                                                <p class="text-base font-bold text-emerald-600">{{ $courseStats['completed_students'] }}</p>
                                            </div>
                                        </div>

                                        <div class="flex gap-2">
                                            <a href="{{ route('teacher.statistics.show', $course) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                </svg>
                                                Détails
                                            </a>
                                            <a href="{{ route('teacher.courses.edit', $course) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-xs font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Éditer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                                <svg class="h-8 w-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun cours créé</p>
                            <a href="{{ route('teacher.courses.create') }}"
                               class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                Créer un cours
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size   = 11;

        function getChartDefaults() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                color:     isDark ? '#94a3b8' : '#64748b',
                tooltipBg: isDark ? '#1e293b' : '#0f172a',
                gridColor: isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.04)',
            };
        }

        const statCharts = {};

        function buildCharts() {
            const { color, tooltipBg, gridColor } = getChartDefaults();
            Chart.defaults.color = color;

            Object.values(statCharts).forEach(c => c?.destroy());

            const enrollCtx = document.getElementById('enrollmentsChart');
            if (enrollCtx) {
                statCharts.enrollments = new Chart(enrollCtx, {
                    type: 'bar',
                    data: {
                        labels: @json(collect($chartData['monthly_enrollments'])->pluck('month')),
                        datasets: [{
                            label: 'Nouvelles inscriptions',
                            data: @json(collect($chartData['monthly_enrollments'])->pluck('count')),
                            backgroundColor: 'rgba(79,70,229,0.75)',
                            borderColor: 'rgb(79,70,229)',
                            borderWidth: 1,
                            borderRadius: 5,
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { backgroundColor: tooltipBg, padding: 10, cornerRadius: 8 } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0, color }, grid: { color: gridColor }, border: { dash: [4,4] } },
                            x: { grid: { display: false }, ticks: { color } }
                        }
                    }
                });
            }

            const progressCtx = document.getElementById('coursesProgressChart');
            if (progressCtx) {
                statCharts.progress = new Chart(progressCtx, {
                    type: 'bar',
                    data: {
                        labels: @json(collect($chartData['courses_progress'])->pluck('name')),
                        datasets: [{
                            label: 'Progression moyenne (%)',
                            data: @json(collect($chartData['courses_progress'])->pluck('progress')),
                            backgroundColor: 'rgba(16,185,129,0.75)',
                            borderColor: 'rgb(16,185,129)',
                            borderWidth: 1,
                            borderRadius: 5,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { backgroundColor: tooltipBg, padding: 10, cornerRadius: 8 } },
                        scales: {
                            x: { beginAtZero: true, max: 100, grid: { color: gridColor }, border: { dash: [4,4] }, ticks: { color } },
                            y: { grid: { display: false }, ticks: { color } }
                        }
                    }
                });
            }
        }

        buildCharts();

        // Rebuild charts on dark mode toggle
        const statsObserver = new MutationObserver(() => buildCharts());
        statsObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    </script>
    @endpush
</x-app-layout>
