<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Nouvelle catégorie</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Remplissez les informations de la catégorie</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">
                @csrf

                <div class="card">
                    <div class="card-body space-y-5">

                        <!-- Nom -->
                        <div>
                            <label for="name" class="form-label">
                                Nom de la catégorie <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   required
                                   x-data
                                   @input="$nextTick(() => {
                                       const slug = $event.target.value
                                           .toLowerCase()
                                           .normalize('NFD')
                                           .replace(/[\u0300-\u036f]/g, '')
                                           .replace(/[^a-z0-9]+/g, '-')
                                           .replace(/^-+|-+$/g, '');
                                       document.getElementById('slug').value = slug;
                                   })"
                                   class="form-input"
                                   placeholder="Ex: Mathématiques">
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug" class="form-label">
                                Slug (URL) <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="slug"
                                   id="slug"
                                   value="{{ old('slug') }}"
                                   required
                                   class="form-input"
                                   placeholder="Ex: mathematiques">
                            <p class="form-hint">Généré automatiquement à partir du nom. Minuscules et tirets uniquement.</p>
                            @error('slug')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="form-input resize-none"
                                      placeholder="Courte description de la catégorie...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Icône -->
                        <div>
                            <label for="icon" class="form-label">Icône (Emoji)</label>
                            <input type="text"
                                   name="icon"
                                   id="icon"
                                   value="{{ old('icon') }}"
                                   maxlength="10"
                                   class="form-input"
                                   placeholder="Ex: 🔢">
                            <p class="form-hint">Suggestions : 🔢 Maths · 💻 Info · 🔬 Sciences · 🌍 Langues · 📚 Histoire · 🎨 Arts</p>
                            @error('icon')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catégorie parente -->
                        <div>
                            <label for="parent_id" class="form-label">Catégorie parente (optionnel)</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="">— Catégorie principale —</option>
                                @foreach($parentCategories as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->icon }} {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="form-hint">Laissez vide pour créer une catégorie principale</p>
                            @error('parent_id')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Statut -->
                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox"
                                       name="active"
                                       value="1"
                                       {{ old('active', true) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Catégorie active</span>
                            </label>
                            <p class="form-hint ml-6">Les catégories inactives ne sont pas visibles publiquement</p>
                        </div>

                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 py-2">
                    <a href="{{ route('admin.categories.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Créer la catégorie
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
