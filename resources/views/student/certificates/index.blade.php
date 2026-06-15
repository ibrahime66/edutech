<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mes Certificats</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Téléchargez et partagez vos certificats de réussite</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Cours éligibles -->
            @if($eligibleCourses->isNotEmpty())
                <div class="flex items-start gap-4 p-5 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-2xl">
                    <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 dark:bg-emerald-900/50 rounded-xl flex items-center justify-center">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-sm font-bold text-emerald-800 dark:text-emerald-300 mb-3">
                            🎉 Félicitations ! Vous pouvez générer {{ $eligibleCourses->count() }} certificat(s)
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($eligibleCourses as $course)
                                <div class="flex items-center justify-between bg-white dark:bg-slate-800 rounded-xl p-4 border border-emerald-200 dark:border-emerald-800">
                                    <div class="min-w-0 mr-3">
                                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $course->title }}</h3>
                                        <p class="text-xs text-slate-400">Par {{ $course->teacher->name }}</p>
                                    </div>
                                    <form action="{{ route('student.certificates.generate', $course) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 transition-colors flex-shrink-0">
                                            Générer
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Certificats obtenus -->
            @if($certificates->total() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($certificates as $certificate)
                        <div class="card overflow-hidden hover:shadow-card-lg hover:-translate-y-0.5 transition-all duration-200">
                            <!-- Gradient header -->
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white text-center">
                                <div class="text-4xl mb-2">🎓</div>
                                <div class="text-xs font-semibold uppercase tracking-widest opacity-90">Certificat de Complétion</div>
                            </div>

                            <div class="p-5">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 mb-3">
                                    {{ $certificate->course->title }}
                                </h3>

                                <div class="space-y-2 text-xs text-slate-500 dark:text-slate-400 mb-4">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $certificate->course->teacher->name }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $certificate->issued_at->format('d/m/Y') }}
                                    </div>
                                    @if($certificate->score_obtained)
                                        <div class="flex items-center gap-2">
                                            <svg class="h-3.5 w-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Score : {{ number_format($certificate->score_obtained, 1) }}%
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('student.certificates.show', $certificate) }}"
                                       class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-indigo-600 text-white text-xs font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                        Voir les détails
                                    </a>
                                    <a href="{{ route('student.certificates.download', $certificate) }}"
                                       class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-xs font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                        📥 Télécharger PDF
                                    </a>
                                </div>

                                <!-- Code de vérification -->
                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                                    <p class="text-xs text-slate-400 mb-1.5">Code de vérification :</p>
                                    <input type="text"
                                           value="{{ route('certificates.verify', $certificate->uuid) }}"
                                           class="w-full text-xs border border-slate-200 dark:border-slate-600 rounded-lg px-3 py-1.5 bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300"
                                           readonly
                                           onclick="this.select()">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>{{ $certificates->links() }}</div>

            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-purple-50 dark:bg-purple-900/30 mx-auto">
                            <span class="text-3xl">📜</span>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun certificat pour le moment</p>
                        <p class="text-xs text-slate-400 mt-1">Complétez vos cours pour obtenir vos certificats</p>
                        <a href="{{ route('student.enrollments.index') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            Voir mes cours
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
