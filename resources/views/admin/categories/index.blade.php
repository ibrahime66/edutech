<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Gestion des Catégories</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Organiser le contenu de la plateforme</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle catégorie
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if($rootCategories->count() > 0)
                <div class="space-y-3">
                    @foreach($rootCategories as $category)
                        <div class="card overflow-hidden">
                            <!-- Catégorie parente -->
                            <div class="flex items-center justify-between p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60">
                                <div class="flex items-center gap-4">
                                    <div class="text-3xl leading-none">{{ $category->icon ?? '📁' }}</div>
                                    <div>
                                        <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $category->name }}</h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                            {{ $category->slug }} •
                                            {{ $category->courses()->count() }} cours
                                            @if($category->children->count() > 0)
                                                • {{ $category->children->count() }} sous-catégories
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if($category->active)
                                        <span class="badge badge-success">Actif</span>
                                    @else
                                        <span class="badge badge-neutral">Inactif</span>
                                    @endif

                                    <div class="flex gap-1.5">
                                        <a href="{{ route('admin.categories.show', $category) }}"
                                           class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-colors"
                                           title="Voir les détails">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                                           title="Éditer">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.categories.destroy', $category) }}"
                                              class="inline"
                                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors"
                                                    title="Supprimer">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Sous-catégories -->
                            @if($category->children->count() > 0)
                                <div class="p-4 space-y-2 bg-white dark:bg-slate-800">
                                    @foreach($category->children as $child)
                                        <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700 rounded-xl">
                                            <div class="flex items-center gap-3">
                                                <div class="text-xl leading-none">{{ $child->icon ?? '📄' }}</div>
                                                <div>
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $child->name }}</h4>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                                        {{ $child->slug }} • {{ $child->courses()->count() }} cours
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                @if($child->active)
                                                    <span class="badge badge-success">Actif</span>
                                                @else
                                                    <span class="badge badge-neutral">Inactif</span>
                                                @endif

                                                <div class="flex gap-1">
                                                    <a href="{{ route('admin.categories.show', $child) }}"
                                                       class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-colors"
                                                       title="Voir">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('admin.categories.edit', $child) }}"
                                                       class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                                                       title="Éditer">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </a>
                                                    <form method="POST"
                                                          action="{{ route('admin.categories.destroy', $child) }}"
                                                          class="inline"
                                                          onsubmit="return confirm('Supprimer cette sous-catégorie ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors"
                                                                title="Supprimer">
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon bg-indigo-50 dark:bg-indigo-900/30 mx-auto">
                            <span class="text-3xl">📂</span>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mt-2">Aucune catégorie créée</p>
                        <p class="text-xs text-slate-400 mt-1">Commencez par créer votre première catégorie</p>
                        <a href="{{ route('admin.categories.create') }}"
                           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                            Créer la première catégorie
                        </a>
                    </div>
                </div>
            @endif

            <!-- Instructions -->
            <div class="flex items-start gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center">
                    <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-blue-800 dark:text-blue-300 mb-1">À propos des catégories</p>
                    <ul class="text-xs text-blue-700 dark:text-blue-400 space-y-1 list-disc list-inside">
                        <li>Les <strong>catégories principales</strong> peuvent contenir des sous-catégories</li>
                        <li>Chaque cours doit être assigné à une catégorie</li>
                        <li>Une catégorie ne peut être supprimée si des cours l'utilisent</li>
                        <li>Le slug doit être unique et en minuscules (ex: mathematiques)</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
