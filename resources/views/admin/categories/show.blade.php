<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.categories.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $category->name }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Détails de la catégorie</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.categories.edit', $category) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Éditer
                </a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline"
                      onsubmit="return confirm('Supprimer cette catégorie ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Informations principales -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-start gap-6">
                        <div class="text-5xl leading-none">{{ $category->icon ?? '📁' }}</div>
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $category->name }}</h2>
                                @if($category->active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-neutral">Inactif</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">
                                <span class="font-medium text-slate-700 dark:text-slate-300">Slug :</span> {{ $category->slug }}
                            </p>
                            @if($category->parent)
                                <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">
                                    <span class="font-medium text-slate-700 dark:text-slate-300">Catégorie parente :</span>
                                    <a href="{{ route('admin.categories.show', $category->parent) }}"
                                       class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                        {{ $category->parent->icon }} {{ $category->parent->name }}
                                    </a>
                                </p>
                            @endif
                            <p class="text-xs text-slate-400 dark:text-slate-500">
                                Ordre : {{ $category->order_index }} · Créée le {{ $category->created_at->format('d/m/Y') }}
                            </p>
                            @if($category->description)
                                <div class="mt-4 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $category->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="card-hover p-6">
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_courses'] }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Total cours</p>
                </div>
                <div class="card-hover p-6">
                    <p class="text-3xl font-bold text-emerald-600">{{ $stats['published_courses'] }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Cours publiés</p>
                </div>
                <div class="card-hover p-6">
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['subcategories'] }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sous-catégories</p>
                </div>
            </div>

            <!-- Sous-catégories -->
            @if($category->children->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            Sous-catégories ({{ $category->children->count() }})
                        </h3>
                    </div>
                    <div class="card-body space-y-2">
                        @foreach($category->children as $child)
                            <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 border border-slate-100 dark:border-slate-700 rounded-xl hover:border-indigo-200 dark:hover:border-indigo-700 transition-colors">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl leading-none">{{ $child->icon ?? '📄' }}</span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $child->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $child->slug }} · {{ $child->courses()->count() }} cours</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.categories.show', $child) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 rounded-lg transition-colors">
                                    Voir
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Cours de cette catégorie -->
            @if($category->courses->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            Cours dans cette catégorie ({{ $category->courses->count() }})
                        </h3>
                    </div>
                    <div class="card-body space-y-2">
                        @foreach($category->courses as $course)
                            <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $course->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Par {{ $course->teacher->name }} · Créé le {{ $course->created_at->format('d/m/Y') }}
                                    </p>
                                </div>
                                <span class="badge
                                    @if($course->status === 'published') badge-success
                                    @elseif($course->status === 'draft') badge-neutral
                                    @elseif($course->status === 'under_review') badge-warning
                                    @else badge-danger @endif">
                                    @if($course->status === 'published') Publié
                                    @elseif($course->status === 'draft') Brouillon
                                    @elseif($course->status === 'under_review') En révision
                                    @else Rejeté @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="empty-state">
                        <p class="text-sm text-slate-500 dark:text-slate-400">Aucun cours dans cette catégorie pour le moment</p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
