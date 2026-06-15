<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Ma Progression</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Suivi de votre apprentissage</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- KPI -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach([
                    ['label' => 'Total Cours',        'value' => $globalStats['total_courses'],              'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50 dark:bg-indigo-900/30'],
                    ['label' => 'Cours Complétés',    'value' => $globalStats['completed_courses'],          'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/30'],
                    ['label' => 'Leçons Terminées',   'value' => $globalStats['total_lessons_completed'],    'color' => 'text-amber-600',   'bg' => 'bg-amber-50 dark:bg-amber-900/30'],
                    ['label' => 'Temps Total',        'value' => $globalStats['total_time_spent_formatted'], 'color' => 'text-purple-600',  'bg' => 'bg-purple-50 dark:bg-purple-900/30'],
                ] as $stat)
                    <div class="card p-5">
                        <div class="w-10 h-10 {{ $stat['bg'] }} rounded-xl flex items-center justify-center mb-3">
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
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Activité des 7 derniers jours</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 160px;">
                            <canvas id="dailyProgressChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Statut des Cours</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 160px;">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des cours -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mes Cours</h3>
                </div>
                <div class="card-body">
                    @if($coursesProgress->count() > 0)
                        <div class="space-y-4">
                            @foreach($coursesProgress as $courseProgress)
                                @php $course = $courseProgress['course']; $progress = $courseProgress['progress_percentage']; @endphp
                                <div class="flex items-start gap-4 p-4 border border-slate-100 dark:border-slate-700 rounded-xl hover:border-indigo-200 dark:hover:border-indigo-700 transition-all duration-200">
                                    <div class="flex-shrink-0 w-20 h-14 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700">
                                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <div>
                                                <h4 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $course->title }}</h4>
                                                <p class="text-xs text-slate-400">{{ $course->teacher->name }} · {{ $course->category->name }}</p>
                                            </div>
                                            @if($progress >= 100)
                                                <span class="badge badge-success flex-shrink-0">Terminé</span>
                                            @elseif($progress > 0)
                                                <span class="badge badge-warning flex-shrink-0">En cours</span>
                                            @else
                                                <span class="badge badge-neutral flex-shrink-0">Non démarré</span>
                                            @endif
                                        </div>

                                        <div class="mb-3">
                                            <div class="flex justify-between text-xs mb-1.5">
                                                <span class="text-slate-500 dark:text-slate-400">{{ $courseProgress['completed_lessons'] }} / {{ $courseProgress['total_lessons'] }} leçons</span>
                                                <span class="font-bold {{ $progress >= 100 ? 'text-emerald-600' : 'text-indigo-600' }}">{{ $progress }}%</span>
                                            </div>
                                            <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all {{ $progress >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }}"
                                                     style="width: {{ $progress }}%"></div>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-400">⏱️ {{ gmdate('H:i', $courseProgress['time_spent']) }}</span>
                                            <a href="{{ route('student.enrollments.show', $course) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                                                {{ $progress === 0 ? '🚀 Commencer' : ($progress >= 100 ? '🔍 Revoir' : '▶️ Continuer') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state py-10">
                            <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                                <span class="text-3xl">📚</span>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun cours inscrit</p>
                            <a href="{{ route('student.courses.index') }}"
                               class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                Parcourir les cours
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
        function getDefaults() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                color:     isDark ? '#94a3b8' : '#64748b',
                tooltipBg: isDark ? '#1e293b' : '#0f172a',
                gridColor: isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.04)',
            };
        }

        const progressCharts = {};

        function buildCharts() {
            const { color, tooltipBg, gridColor } = getDefaults();
            Chart.defaults.color = color;
            Object.values(progressCharts).forEach(c => c?.destroy());

            const dailyCtx = document.getElementById('dailyProgressChart');
            if (dailyCtx) {
                progressCharts.daily = new Chart(dailyCtx, {
                    type: 'line',
                    data: {
                        labels: @json($chartData['daily_progress']->pluck('date')),
                        datasets: [{
                            label: 'Leçons complétées',
                            data: @json($chartData['daily_progress']->pluck('count')),
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79,70,229,0.08)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#4f46e5',
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { backgroundColor: tooltipBg, padding: 10, cornerRadius: 8 } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, color }, grid: { color: gridColor } },
                            x: { grid: { display: false }, ticks: { color } }
                        }
                    }
                });
            }

            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const isDark = document.documentElement.classList.contains('dark');
                progressCharts.status = new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Terminés', 'En cours', 'Non démarrés'],
                        datasets: [{
                            data: [
                                {{ $chartData['status_distribution']['completed'] }},
                                {{ $chartData['status_distribution']['in_progress'] }},
                                {{ $chartData['status_distribution']['not_started'] }}
                            ],
                            backgroundColor: ['#059669', '#d97706', '#94a3b8'],
                            borderColor: isDark ? '#1e293b' : '#ffffff',
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        cutout: '60%',
                        plugins: {
                            legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, color } },
                            tooltip: { backgroundColor: tooltipBg, padding: 10, cornerRadius: 8 }
                        }
                    }
                });
            }
        }

        buildCharts();
        const progressObserver = new MutationObserver(() => buildCharts());
        progressObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    </script>
    @endpush
</x-app-layout>
