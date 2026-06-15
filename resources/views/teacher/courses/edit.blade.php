<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.courses.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">Modifier le cours</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5 truncate max-w-xs">{{ $course->title }}</p>
                </div>
            </div>
            <a href="{{ route('teacher.courses.show', $course) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 text-white text-sm font-semibold rounded-xl hover:bg-amber-600 transition-colors shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Lire le cours
            </a>
        </div>
    </x-slot>

    <div class="py-8" x-data="courseEditor()">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Alertes statut -->
            @if($course->status === 'rejected' && $course->rejection_reason)
                <div class="flex items-start gap-3 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
                    <svg class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-red-800 dark:text-red-300">Cours rejeté</p>
                        <p class="text-sm text-red-700 dark:text-red-400 mt-0.5">{{ $course->rejection_reason }}</p>
                    </div>
                </div>
            @endif

            @if($course->status === 'under_review')
                <div class="flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl">
                    <svg class="h-5 w-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm text-amber-800 dark:text-amber-300">
                        Ce cours est en cours de révision par l'administrateur. Modifications limitées.
                    </p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Formulaire principal -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Infos du cours -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Informations du cours</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('teacher.courses.update', $course) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="space-y-5">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="title" class="form-label">Titre du cours <span class="text-red-500">*</span></label>
                                    <input type="text" name="title" id="title"
                                           value="{{ old('title', $course->title) }}" required maxlength="255"
                                           class="form-input">
                                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="description" class="form-label">Description <span class="text-red-500">*</span></label>
                                    <textarea name="description" id="description" rows="6" required minlength="50"
                                              class="form-input resize-none">{{ old('description', $course->description) }}</textarea>
                                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="category_id" class="form-label">Catégorie <span class="text-red-500">*</span></label>
                                        <select name="category_id" id="category_id" required class="form-select">
                                            <option value="">Sélectionner une catégorie</option>
                                            @foreach($categories as $category)
                                                <optgroup label="{{ $category->icon }} {{ $category->name }}">
                                                    <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                    @foreach($category->children as $child)
                                                        <option value="{{ $child->id }}" {{ old('category_id', $course->category_id) == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;└─ {{ $child->name }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                        @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="level" class="form-label">Niveau <span class="text-red-500">*</span></label>
                                        <select name="level" id="level" required class="form-select">
                                            <option value="beginner"     {{ old('level', $course->level) === 'beginner'     ? 'selected' : '' }}>🟢 Débutant</option>
                                            <option value="intermediate" {{ old('level', $course->level) === 'intermediate' ? 'selected' : '' }}>🟡 Intermédiaire</option>
                                            <option value="advanced"     {{ old('level', $course->level) === 'advanced'     ? 'selected' : '' }}>🔴 Avancé</option>
                                        </select>
                                        @error('level')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                                    <div>
                                        <label for="language" class="form-label">Langue <span class="text-red-500">*</span></label>
                                        <select name="language" id="language" required class="form-select">
                                            <option value="Français" {{ old('language', $course->language) === 'Français' ? 'selected' : '' }}>Français</option>
                                            <option value="Anglais"  {{ old('language', $course->language) === 'Anglais'  ? 'selected' : '' }}>Anglais</option>
                                            <option value="Arabe"    {{ old('language', $course->language) === 'Arabe'    ? 'selected' : '' }}>Arabe</option>
                                            <option value="Wolof"    {{ old('language', $course->language) === 'Wolof'    ? 'selected' : '' }}>Wolof</option>
                                            <option value="Swahili"  {{ old('language', $course->language) === 'Swahili'  ? 'selected' : '' }}>Swahili</option>
                                        </select>
                                        @error('language')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="price" class="form-label">Prix (FCFA)</label>
                                        <input type="number" name="price" id="price"
                                               value="{{ old('price', $course->price) }}" min="0" step="0.01"
                                               class="form-input">
                                        @error('price')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="duration_hours" class="form-label">Durée (heures)</label>
                                        <input type="number" name="duration_hours" id="duration_hours"
                                               value="{{ old('duration_hours', $course->duration_hours) }}" min="1"
                                               class="form-input">
                                        @error('duration_hours')<p class="form-error">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="thumbnail" class="form-label">Image de couverture</label>
                                    @if($course->thumbnail)
                                        <div class="mb-3">
                                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}"
                                                 class="h-36 rounded-xl object-cover ring-1 ring-slate-100 dark:ring-slate-700">
                                        </div>
                                    @endif
                                    <input type="file" name="thumbnail" id="thumbnail"
                                           accept="image/jpeg,image/png,image/jpg,image/webp"
                                           class="w-full text-sm text-slate-500 dark:text-slate-400
                                                  file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                                  file:text-sm file:font-semibold
                                                  file:bg-indigo-50 dark:file:bg-indigo-900/30 file:text-indigo-700 dark:file:text-indigo-400
                                                  hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900/50">
                                    <p class="form-hint">JPEG, PNG, JPG ou WEBP. Max 2 Mo.</p>
                                    @error('thumbnail')<p class="form-error">{{ $message }}</p>@enderror
                                </div>

                                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-700">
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

                    <!-- Modules & Leçons -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Modules et Leçons</h3>
                            <button @click="openModuleModal(null)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Ajouter un module
                            </button>
                        </div>
                        <div class="card-body">
                            @if($course->modules->count() > 0)
                                <div class="space-y-3">
                                    @foreach($course->modules as $module)
                                        <div class="border border-slate-100 dark:border-slate-700 rounded-xl p-4 hover:border-slate-200 dark:hover:border-slate-600 transition-colors">
                                            <div class="flex items-start justify-between mb-3">
                                                <div>
                                                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $module->title }}</h4>
                                                    @if($module->description)
                                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $module->description }}</p>
                                                    @endif
                                                    <p class="text-xs text-slate-400 mt-1">{{ $module->lessons->count() }} leçons · {{ $module->duration_minutes ?? 0 }} min</p>
                                                </div>
                                                <div class="flex gap-1.5 flex-shrink-0">
                                                    <button @click="openModuleModal({{ $module->id }}, '{{ addslashes($module->title) }}', '{{ addslashes($module->description) }}', {{ $module->duration_minutes ?? 0 }})"
                                                            class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition-colors">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </button>
                                                    <form action="{{ route('teacher.courses.modules.destroy', [$course, $module]) }}" method="POST"
                                                          onsubmit="return confirm('Supprimer ce module et toutes ses leçons ?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            @if($module->lessons->count() > 0)
                                                <div class="ml-3 space-y-1.5 mb-3">
                                                    @foreach($module->lessons as $lesson)
                                                        <div class="flex items-center justify-between py-2 px-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                            <div class="flex items-center gap-2">
                                                                <span class="text-base leading-none">
                                                                    @if($lesson->content_type === 'video') 🎥
                                                                    @elseif($lesson->content_type === 'text') 📝
                                                                    @elseif($lesson->content_type === 'pdf') 📄
                                                                    @else 🔗 @endif
                                                                </span>
                                                                <div>
                                                                    <span class="text-xs font-medium text-slate-800 dark:text-slate-100">{{ $lesson->title }}</span>
                                                                    <span class="text-xs text-slate-400 ml-2">{{ $lesson->duration_minutes ?? 0 }} min</span>
                                                                    @if($lesson->is_free)
                                                                        <span class="ml-2 px-1.5 py-0.5 text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded">Gratuit</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="flex gap-1">
                                                                <button @click="openLessonModal({{ $module->id }}, {{ $lesson->id }})"
                                                                        class="p-1 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded transition-colors">
                                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                                    </svg>
                                                                </button>
                                                                <form action="{{ route('teacher.courses.modules.lessons.destroy', [$course, $module, $lesson]) }}"
                                                                      method="POST" onsubmit="return confirm('Supprimer cette leçon ?')" class="inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                            class="p-1 text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded transition-colors">
                                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                        </svg>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            <button @click="openLessonModal({{ $module->id }}, null)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/30 transition-colors">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Ajouter une leçon
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state py-10">
                                    <div class="empty-state-icon bg-slate-100 dark:bg-slate-700 mx-auto">
                                        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">Aucun module créé</p>
                                    <p class="text-xs text-slate-400 mt-1">Ajoutez au moins 1 module avec 2 leçons pour soumettre</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-5">

                    <!-- Statut -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Statut du cours</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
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

                            @if($course->status === 'draft')
                                <form action="{{ route('teacher.courses.submit', $course) }}" method="POST"
                                      onsubmit="return confirm('Soumettre ce cours pour validation ?')">
                                    @csrf
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-colors shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Soumettre pour validation
                                    </button>
                                </form>
                                <p class="form-hint mt-2">Requis : 1 module, 2 leçons minimum</p>
                            @endif
                            @if($course->status === 'published')
                                <p class="text-xs text-emerald-600 dark:text-emerald-400">✅ Ce cours est visible par les étudiants</p>
                            @endif
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Statistiques</h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3 text-sm">
                                @foreach([
                                    ['Modules',       $course->modules->count()],
                                    ['Leçons',        $course->modules->sum(fn($m) => $m->lessons->count())],
                                    ['Inscriptions',  $course->enrollments->count()],
                                    ['Créé le',       $course->created_at->format('d/m/Y')],
                                ] as [$label, $value])
                                    <div class="flex justify-between py-2 border-b border-slate-50 dark:border-slate-700/50 last:border-0">
                                        <span class="text-slate-500 dark:text-slate-400">{{ $label }}</span>
                                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Zone dangereuse -->
                    @if($course->status === 'draft' && $course->enrollments->count() === 0)
                        <div class="card border-2 border-red-200 dark:border-red-800">
                            <div class="card-header bg-red-50 dark:bg-red-900/20 border-red-100 dark:border-red-800">
                                <h3 class="text-xs font-semibold text-red-700 dark:text-red-400">Zone dangereuse</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('teacher.courses.destroy', $course) }}" method="POST"
                                      onsubmit="return confirm('Supprimer définitivement ce cours ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Supprimer le cours
                                    </button>
                                </form>
                                <p class="form-hint mt-2">Suppression définitive (brouillon seulement)</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Modal Module -->
            <div x-show="showModuleModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/70 backdrop-blur-sm"
                 style="display: none;">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-card-xl border border-slate-100 dark:border-slate-700 max-w-md w-full p-6"
                     @click.stop>
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white"
                            x-text="moduleForm.id ? 'Modifier le module' : 'Nouveau module'"></h3>
                        <button @click="showModuleModal = false"
                                class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form :action="moduleForm.id ? '{{ route('teacher.courses.modules.update', [$course, ':moduleId']) }}'.replace(':moduleId', moduleForm.id) : '{{ route('teacher.courses.modules.store', $course) }}'"
                          method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" :value="moduleForm.id ? 'PUT' : 'POST'">

                        <div>
                            <label class="form-label">Titre <span class="text-red-500">*</span></label>
                            <input type="text" name="title" x-model="moduleForm.title" required maxlength="255" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Description</label>
                            <textarea name="description" x-model="moduleForm.description" rows="3" maxlength="1000" class="form-input resize-none"></textarea>
                        </div>
                        <div>
                            <label class="form-label">Durée (minutes)</label>
                            <input type="number" name="duration_minutes" x-model="moduleForm.duration_minutes" min="1" class="form-input">
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="showModuleModal = false"
                                    class="flex-1 px-4 py-2.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                <span x-text="moduleForm.id ? 'Mettre à jour' : 'Créer'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Leçon -->
            <div x-show="showLessonModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/70 backdrop-blur-sm"
                 style="display: none;">
                <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-card-xl border border-slate-100 dark:border-slate-700 max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto"
                     @click.stop>
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white"
                            x-text="lessonForm.id ? 'Modifier la leçon' : 'Nouvelle leçon'"></h3>
                        <button @click="showLessonModal = false"
                                class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form id="lessonForm" method="POST" enctype="multipart/form-data"
                          @submit.prevent="submitLesson($event)" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="lessonMethod" value="POST">

                        <div>
                            <label class="form-label">Titre <span class="text-red-500">*</span></label>
                            <input type="text" name="title" x-model="lessonForm.title" required maxlength="255" class="form-input">
                        </div>

                        <div>
                            <label class="form-label">Type de contenu <span class="text-red-500">*</span></label>
                            <select name="content_type" x-model="lessonForm.content_type" required
                                    @change="lessonForm.fileLabel = ''; document.getElementById('lesson_file_input').value = ''; updateFileAccept($event.target.value);"
                                    class="form-select">
                                <option value="video">🎥 Vidéo</option>
                                <option value="text">📝 Texte</option>
                                <option value="pdf">📄 PDF</option>
                                <option value="link">🔗 Lien externe</option>
                            </select>
                        </div>

                        <div x-show="lessonForm.content_type === 'video' || lessonForm.content_type === 'pdf'">
                            <label class="form-label" x-text="lessonForm.content_type === 'video' ? 'Fichier vidéo' : 'Fichier PDF'"></label>
                            <input type="file" id="lesson_file_input"
                                   class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-900/30 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-100"
                                   @change="onFileChange($event)">
                            <p x-show="lessonForm.fileLabel" class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">
                                ✓ <span x-text="lessonForm.fileLabel"></span>
                            </p>
                        </div>

                        <div x-show="lessonForm.content_type === 'video' || lessonForm.content_type === 'link'">
                            <label class="form-label" x-text="lessonForm.content_type === 'video' ? 'Ou URL YouTube/Vimeo' : 'URL du lien'"></label>
                            <input type="text" name="content_url" x-model="lessonForm.content_url"
                                   :placeholder="lessonForm.content_type === 'video' ? 'https://youtube.com/...' : 'https://...'"
                                   class="form-input">
                        </div>

                        <div x-show="lessonForm.content_type === 'text'">
                            <label class="form-label">Contenu texte</label>
                            <textarea name="content_body" x-model="lessonForm.content_body" rows="10" class="form-input resize-y"></textarea>
                        </div>

                        <div>
                            <label class="form-label">Durée (minutes)</label>
                            <input type="number" name="duration_minutes" x-model="lessonForm.duration_minutes" min="1" class="form-input">
                        </div>

                        <div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_free" id="is_free" x-model="lessonForm.is_free"
                                       class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Leçon gratuite (accessible sans inscription)</span>
                            </label>
                        </div>

                        <!-- Barre de progression -->
                        <div x-show="lessonForm.uploading" class="mt-2">
                            <div class="flex justify-between text-xs text-slate-500 dark:text-slate-400 mb-1">
                                <span>Upload en cours…</span>
                                <span x-text="lessonForm.uploadPct + '%'"></span>
                            </div>
                            <div class="progress-bar h-2">
                                <div class="progress-fill h-2 bg-indigo-600"
                                     :style="'width:' + lessonForm.uploadPct + '%'"></div>
                            </div>
                        </div>

                        <!-- Erreur -->
                        <div x-show="lessonForm.errorMsg"
                             class="p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
                            <p class="text-sm text-red-700 dark:text-red-400" x-text="lessonForm.errorMsg"></p>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="showLessonModal = false" :disabled="lessonForm.uploading"
                                    class="flex-1 px-4 py-2.5 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-600 disabled:opacity-50 transition-colors">
                                Annuler
                            </button>
                            <button type="submit" :disabled="lessonForm.uploading"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <svg x-show="lessonForm.uploading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span x-text="lessonForm.uploading ? 'Upload…' : (lessonForm.id ? 'Mettre à jour' : 'Créer')"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        function courseEditor() {
            return {
                showModuleModal: false,
                showLessonModal: false,
                moduleForm: { id: null, title: '', description: '', duration_minutes: '' },
                lessonForm: { id: null, module_id: null, title: '', content_type: 'video', content_url: '', content_body: '', duration_minutes: '', is_free: false, uploading: false, uploadPct: 0, errorMsg: '', fileLabel: '' },

                openModuleModal(id = null, title = '', description = '', duration = '') {
                    this.moduleForm = { id, title, description, duration_minutes: duration };
                    this.showModuleModal = true;
                },

                openLessonModal(moduleId, lessonId = null) {
                    this.lessonForm = { id: lessonId, module_id: moduleId, title: '', content_type: 'video', content_url: '', content_body: '', duration_minutes: '', is_free: false, uploading: false, uploadPct: 0, errorMsg: '', fileLabel: '' };
                    this.$nextTick(() => {
                        const fi = document.getElementById('lesson_file_input');
                        if (fi) { fi.value = ''; fi.accept = 'video/mp4,video/webm,video/quicktime,video/*'; }
                    });
                    this.showLessonModal = true;
                },

                onFileChange(event) {
                    const file = event.target.files[0];
                    this.lessonForm.fileLabel = file ? file.name + ' (' + (file.size / 1024 / 1024).toFixed(1) + ' Mo)' : '';
                },

                updateFileAccept(type) {
                    const fi = document.getElementById('lesson_file_input');
                    if (!fi) return;
                    fi.accept = type === 'pdf' ? 'application/pdf' : 'video/mp4,video/webm,video/quicktime,video/ogg,video/*';
                },

                submitLesson() {
                    const type  = this.lessonForm.content_type;
                    const modId = this.lessonForm.module_id;
                    const lesId = this.lessonForm.id;

                    const storeUrl  = '{{ route('teacher.courses.modules.lessons.store',  [$course, ':mid']) }}'.replace(':mid', modId);
                    const updateUrl = '{{ route('teacher.courses.modules.lessons.update', [$course, ':mid', ':lid']) }}'.replace(':mid', modId).replace(':lid', lesId);
                    const actionUrl = lesId ? updateUrl : storeUrl;

                    const fd = new FormData();
                    fd.append('_token', document.querySelector('#lessonForm [name="_token"]').value);
                    fd.append('_method', lesId ? 'PUT' : 'POST');
                    fd.append('title', this.lessonForm.title || '');
                    fd.append('content_type', type);
                    fd.append('duration_minutes', this.lessonForm.duration_minutes || '');
                    fd.append('is_free', this.lessonForm.is_free ? '1' : '0');

                    if (type === 'video') {
                        const fi = document.getElementById('lesson_file_input');
                        if (fi && fi.files.length > 0) fd.append('content_file', fi.files[0]);
                        else fd.append('content_url', this.lessonForm.content_url || '');
                    } else if (type === 'pdf') {
                        const fi = document.getElementById('lesson_file_input');
                        if (fi && fi.files.length > 0) fd.append('content_file', fi.files[0]);
                    } else if (type === 'link') {
                        fd.append('content_url', this.lessonForm.content_url || '');
                    } else if (type === 'text') {
                        fd.append('content_body', this.lessonForm.content_body || '');
                    }

                    this.lessonForm.uploading = true;
                    this.lessonForm.uploadPct = 0;
                    this.lessonForm.errorMsg  = '';

                    const self = this;
                    const xhr  = new XMLHttpRequest();

                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) self.lessonForm.uploadPct = Math.round((e.loaded / e.total) * 100);
                    });

                    xhr.addEventListener('load', function() {
                        self.lessonForm.uploading = false;
                        if (xhr.status >= 200 && xhr.status < 400) {
                            window.location.reload();
                        } else {
                            try {
                                const resp = JSON.parse(xhr.responseText);
                                self.lessonForm.errorMsg = Object.values(resp.errors || {}).flat().join(' ') || 'Erreur lors de l\'enregistrement.';
                            } catch(e) {
                                self.lessonForm.errorMsg = 'Erreur ' + xhr.status + '. Vérifiez la taille du fichier (max 500 Mo).';
                            }
                        }
                    });

                    xhr.addEventListener('error', function() {
                        self.lessonForm.uploading = false;
                        self.lessonForm.errorMsg  = 'Erreur réseau. Vérifiez votre connexion.';
                    });

                    xhr.open('POST', actionUrl);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.send(fd);
                },
            };
        }
    </script>
    @endpush

    <style>[x-cloak] { display: none !important; }</style>
</x-app-layout>
