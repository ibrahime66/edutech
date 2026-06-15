<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('teacher.courses.index') }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Nouveau cours</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Remplissez les informations de votre cours</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('teacher.courses.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf

                <!-- Title & Description -->
                <div class="card">
                    <div class="card-body space-y-5">
                        <div>
                            <x-input-label for="title">
                                Titre du cours <span class="text-red-500">*</span>
                            </x-input-label>
                            <x-text-input id="title" name="title" type="text"
                                          :value="old('title')" required maxlength="255"
                                          placeholder="Ex: Introduction à Python pour débutants"/>
                            <x-input-error :messages="$errors->get('title')" class="mt-2"/>
                        </div>
                        <div>
                            <x-input-label for="description">
                                Description <span class="text-red-500">*</span>
                            </x-input-label>
                            <textarea id="description" name="description" rows="5" required minlength="50"
                                      placeholder="Décrivez votre cours en détail (minimum 50 caractères)..."
                                      class="form-input resize-none">{{ old('description') }}</textarea>
                            <p class="form-hint">Minimum 50 caractères.</p>
                            <x-input-error :messages="$errors->get('description')" class="mt-2"/>
                        </div>
                    </div>
                </div>

                <!-- Classification -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Classification</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="category_id">Catégorie <span class="text-red-500">*</span></x-input-label>
                                <select id="category_id" name="category_id" required class="form-select">
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach($categories as $category)
                                        <optgroup label="{{ $category->name }}">
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @foreach($category->children as $child)
                                                <option value="{{ $child->id }}" {{ old('category_id') == $child->id ? 'selected' : '' }}>└ {{ $child->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2"/>
                            </div>
                            <div>
                                <x-input-label for="level">Niveau <span class="text-red-500">*</span></x-input-label>
                                <select id="level" name="level" required class="form-select">
                                    <option value="">Sélectionner un niveau</option>
                                    <option value="beginner"     {{ old('level') === 'beginner'     ? 'selected' : '' }}>Débutant</option>
                                    <option value="intermediate" {{ old('level') === 'intermediate' ? 'selected' : '' }}>Intermédiaire</option>
                                    <option value="advanced"     {{ old('level') === 'advanced'     ? 'selected' : '' }}>Avancé</option>
                                </select>
                                <x-input-error :messages="$errors->get('level')" class="mt-2"/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Détails -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Détails</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <x-input-label for="language">Langue <span class="text-red-500">*</span></x-input-label>
                                <select id="language" name="language" required class="form-select">
                                    <option value="Français" {{ old('language', 'Français') === 'Français' ? 'selected' : '' }}>Français</option>
                                    <option value="Anglais"  {{ old('language') === 'Anglais'  ? 'selected' : '' }}>Anglais</option>
                                    <option value="Arabe"    {{ old('language') === 'Arabe'    ? 'selected' : '' }}>Arabe</option>
                                    <option value="Wolof"    {{ old('language') === 'Wolof'    ? 'selected' : '' }}>Wolof</option>
                                    <option value="Swahili"  {{ old('language') === 'Swahili'  ? 'selected' : '' }}>Swahili</option>
                                </select>
                                <x-input-error :messages="$errors->get('language')" class="mt-2"/>
                            </div>
                            <div>
                                <x-input-label for="price">Prix (FCFA)</x-input-label>
                                <x-text-input id="price" name="price" type="number" :value="old('price', 0)" min="0" step="1" placeholder="0"/>
                                <p class="form-hint">0 = Cours gratuit</p>
                                <x-input-error :messages="$errors->get('price')" class="mt-2"/>
                            </div>
                            <div>
                                <x-input-label for="duration_hours">Durée estimée (h)</x-input-label>
                                <x-text-input id="duration_hours" name="duration_hours" type="number" :value="old('duration_hours')" min="1" placeholder="Ex: 10"/>
                                <p class="form-hint">Durée totale approximative</p>
                                <x-input-error :messages="$errors->get('duration_hours')" class="mt-2"/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thumbnail -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Image de couverture</h3>
                    </div>
                    <div class="card-body">
                        <label for="thumbnail" class="block cursor-pointer group">
                            <div class="border-2 border-dashed border-slate-200 dark:border-slate-600 rounded-xl p-8 text-center hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-all duration-200">
                                <div id="upload-placeholder">
                                    <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700 rounded-xl flex items-center justify-center mx-auto mb-3">
                                        <svg class="h-6 w-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Cliquez pour choisir une image</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">JPEG, PNG, WEBP — max 2 Mo</p>
                                </div>
                                <img id="thumbnail-preview" src="" alt="Prévisualisation"
                                     class="mx-auto max-h-48 rounded-xl object-cover hidden">
                            </div>
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="sr-only" onchange="previewThumbnail(this)">
                        <x-input-error :messages="$errors->get('thumbnail')" class="mt-2"/>
                    </div>
                </div>

                <!-- Info box -->
                <div class="flex items-start gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl">
                    <div class="flex-shrink-0 w-8 h-8 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-blue-800 dark:text-blue-300 mb-1">Après la création</p>
                        <ul class="text-xs text-blue-700 dark:text-blue-400 space-y-1 list-disc list-inside">
                            <li>Vous pourrez ajouter des modules et des leçons</li>
                            <li>Le cours sera en statut "Brouillon" jusqu'à votre soumission</li>
                            <li>L'équipe EduTech validera votre cours avant publication</li>
                        </ul>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 py-2">
                    <a href="{{ route('teacher.courses.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Créer le cours
                    </button>
                </div>

            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewThumbnail(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview     = document.getElementById('thumbnail-preview');
                    const placeholder = document.getElementById('upload-placeholder');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush
</x-app-layout>
