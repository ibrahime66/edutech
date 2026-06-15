<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.show', $category) }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Éditer : {{ $category->name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Modifier les informations de la catégorie</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-body space-y-5">

                        <!-- Nom -->
                        <div>
                            <label for="name" class="form-label">Nom de la catégorie <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $category->name) }}"
                                   required class="form-input">
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug" class="form-label">Slug (URL) <span class="text-red-500">*</span></label>
                            <input type="text" name="slug" id="slug"
                                   value="{{ old('slug', $category->slug) }}"
                                   required class="form-input">
                            <p class="form-hint">Minuscules et tirets uniquement. Doit être unique.</p>
                            @error('slug')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-input resize-none">{{ old('description', $category->description) }}</textarea>
                            @error('description')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Icône -->
                        <div>
                            <label for="icon" class="form-label">Icône (Emoji)</label>
                            <input type="text" name="icon" id="icon"
                                   value="{{ old('icon', $category->icon) }}"
                                   maxlength="10" class="form-input">
                            <p class="form-hint">Suggestions : 🔢 Maths · 💻 Info · 🔬 Sciences · 🌍 Langues · 📚 Histoire · 🎨 Arts</p>
                            @error('icon')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Catégorie parente -->
                        <div>
                            <label for="parent_id" class="form-label">Catégorie parente (optionnel)</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="">— Catégorie principale —</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}"
                                        {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->icon }} {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if($category->parent)
                                <p class="form-hint">Actuellement sous : <strong>{{ $category->parent->name }}</strong></p>
                            @endif
                            @error('parent_id')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Ordre -->
                        <div>
                            <label for="order_index" class="form-label">Ordre d'affichage</label>
                            <input type="number" name="order_index" id="order_index"
                                   value="{{ old('order_index', $category->order_index) }}"
                                   min="0" class="form-input">
                            <p class="form-hint">Nombre plus petit = affiché en premier</p>
                            @error('order_index')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <!-- Statut -->
                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="active" value="1"
                                       {{ old('active', $category->active) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Catégorie active</span>
                            </label>
                            <p class="form-hint ml-6">Les catégories inactives ne sont pas visibles publiquement</p>
                        </div>

                        <!-- Avertissements -->
                        @if($category->courses()->count() > 0)
                            <div class="flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800 rounded-xl">
                                <svg class="h-4 w-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-sm text-amber-800 dark:text-amber-300">
                                    Cette catégorie est utilisée par <strong>{{ $category->courses()->count() }} cours</strong>. Soyez prudent lors de la modification.
                                </p>
                            </div>
                        @endif

                        @if($category->children()->count() > 0)
                            <div class="flex items-start gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl">
                                <svg class="h-4 w-4 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-blue-800 dark:text-blue-300">
                                    Cette catégorie contient <strong>{{ $category->children()->count() }} sous-catégories</strong>.
                                </p>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 py-2">
                    <a href="{{ route('admin.categories.show', $category) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
