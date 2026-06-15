<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Catalogue des cours</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $courses->total() }} cours disponibles</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filtres & Recherche -->
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('student.courses.index') }}" method="GET" class="space-y-4">

                        <!-- Search -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" id="searchInput"
                                   value="{{ request('search') }}"
                                   placeholder="Rechercher un cours, un enseignant..."
                                   autocomplete="off"
                                   class="form-input pl-12 py-3 text-base">
                            <!-- Autocomplete dropdown -->
                            <div id="autocompleteResults"
                                 class="absolute z-20 w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-card-lg mt-1 hidden max-h-64 overflow-y-auto">
                            </div>
                        </div>

                        <!-- Filter row -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">

                            <select name="category" class="form-select text-sm">
                                <option value="">Toutes catégories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}" {{ request('category') == $child->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;└ {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>

                            <select name="level" class="form-select text-sm">
                                <option value="">Tous niveaux</option>
                                <option value="beginner"     {{ request('level') === 'beginner'     ? 'selected' : '' }}>Débutant</option>
                                <option value="intermediate" {{ request('level') === 'intermediate' ? 'selected' : '' }}>Intermédiaire</option>
                                <option value="advanced"     {{ request('level') === 'advanced'     ? 'selected' : '' }}>Avancé</option>
                            </select>

                            <select name="language" class="form-select text-sm">
                                <option value="">Toutes langues</option>
                                <option value="Français" {{ request('language') === 'Français' ? 'selected' : '' }}>Français</option>
                                <option value="Anglais"  {{ request('language') === 'Anglais'  ? 'selected' : '' }}>Anglais</option>
                                <option value="Arabe"    {{ request('language') === 'Arabe'    ? 'selected' : '' }}>Arabe</option>
                                <option value="Wolof"    {{ request('language') === 'Wolof'    ? 'selected' : '' }}>Wolof</option>
                                <option value="Swahili"  {{ request('language') === 'Swahili'  ? 'selected' : '' }}>Swahili</option>
                            </select>

                            <select name="duration" class="form-select text-sm">
                                <option value="">Toutes durées</option>
                                <option value="0-5"   {{ request('duration') === '0-5'   ? 'selected' : '' }}>0–5 heures</option>
                                <option value="5-10"  {{ request('duration') === '5-10'  ? 'selected' : '' }}>5–10 heures</option>
                                <option value="10-20" {{ request('duration') === '10-20' ? 'selected' : '' }}>10–20 heures</option>
                                <option value="20+"   {{ request('duration') === '20+'   ? 'selected' : '' }}>20+ heures</option>
                            </select>

                            <select name="sort" class="form-select text-sm">
                                <option value="latest"   {{ request('sort') === 'latest'   ? 'selected' : '' }}>Plus récents</option>
                                <option value="oldest"   {{ request('sort') === 'oldest'   ? 'selected' : '' }}>Plus anciens</option>
                                <option value="popular"  {{ request('sort') === 'popular'  ? 'selected' : '' }}>Populaires</option>
                                <option value="shortest" {{ request('sort') === 'shortest' ? 'selected' : '' }}>Plus courts</option>
                                <option value="longest"  {{ request('sort') === 'longest'  ? 'selected' : '' }}>Plus longs</option>
                            </select>

                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                    Filtrer
                                </button>
                                @if(request()->hasAny(['search','category','level','language','duration','sort']))
                                    <a href="{{ route('student.courses.index') }}"
                                       class="inline-flex items-center justify-center px-2.5 py-2.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-500 dark:text-slate-300 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors"
                                       title="Réinitialiser">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Courses Grid -->
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($courses as $course)
                        <div class="card group overflow-hidden hover:shadow-card-lg hover:-translate-y-0.5 transition-all duration-200">

                            <!-- Thumbnail -->
                            <div class="h-44 bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                <img src="{{ $course->thumbnail_url }}"
                                     alt="{{ $course->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>

                            <!-- Content -->
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="badge badge-primary text-[10px]">{{ $course->category->name }}</span>
                                    <span class="badge badge-neutral text-[10px]">
                                        @if($course->level === 'beginner') Débutant
                                        @elseif($course->level === 'intermediate') Intermédiaire
                                        @else Avancé @endif
                                    </span>
                                </div>

                                <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 mb-2 leading-snug">
                                    {{ $course->title }}
                                </h3>

                                <p class="text-xs text-slate-400 dark:text-slate-500 line-clamp-2 mb-4 leading-relaxed">
                                    {{ $course->description }}
                                </p>

                                <div class="flex items-center justify-between text-xs text-slate-400 mb-4 pb-4 border-b border-slate-100 dark:border-slate-700">
                                    <span class="flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $course->teacher->name }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        {{ $course->enrollments_count }} étudiants
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        @if($course->price > 0)
                                            <span class="text-base font-bold text-indigo-600">
                                                {{ number_format($course->price, 0, ',', ' ') }} FCFA
                                            </span>
                                        @else
                                            <span class="badge badge-success">Gratuit</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('student.courses.show', $course) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                                        Voir le cours
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>{{ $courses->links() }}</div>

            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                            <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucun cours trouvé</p>
                        <p class="text-xs text-slate-400 mt-1">Essayez de modifier vos critères de recherche</p>
                        <a href="{{ route('student.courses.index') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            Voir tous les cours
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script>
        const searchInput         = document.getElementById('searchInput');
        const autocompleteResults = document.getElementById('autocompleteResults');
        let debounceTimer;

        searchInput.addEventListener('input', function(e) {
            clearTimeout(debounceTimer);
            const query = e.target.value.trim();
            if (query.length < 2) { autocompleteResults.classList.add('hidden'); return; }
            debounceTimer = setTimeout(() => fetchSuggestions(query), 300);
        });

        async function fetchSuggestions(query) {
            try {
                const res   = await fetch(`{{ route('student.courses.autocomplete') }}?q=${encodeURIComponent(query)}`);
                const items = await res.json();
                displaySuggestions(items);
            } catch (err) { console.error('Autocomplete error:', err); }
        }

        function displaySuggestions(items) {
            const isDark = document.documentElement.classList.contains('dark');
            if (items.length === 0) {
                autocompleteResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400 dark:text-slate-500">Aucun cours trouvé</div>';
            } else {
                autocompleteResults.innerHTML = items.map(c => `
                    <a href="${c.url}" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-b border-slate-100 dark:border-slate-700 last:border-0 group">
                        <div class="w-6 h-6 bg-indigo-100 dark:bg-indigo-900/40 rounded flex items-center justify-center flex-shrink-0">
                            <svg class="h-3 w-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">${escapeHtml(c.title)}</span>
                    </a>
                `).join('');
            }
            autocompleteResults.classList.remove('hidden');
        }

        function escapeHtml(text) {
            const el = document.createElement('div');
            el.textContent = text;
            return el.innerHTML;
        }

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !autocompleteResults.contains(e.target)) {
                autocompleteResults.classList.add('hidden');
            }
        });
    </script>
    @endpush
</x-app-layout>
