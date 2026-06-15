<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}"
               class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
               aria-label="Retour">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Nouvel utilisateur</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Créer un nouveau compte</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
                @csrf

                <div class="card">
                    <div class="card-body space-y-5">

                        <div>
                            <label for="name" class="form-label">Nom complet <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="form-input" placeholder="Ex: Jean Dupont">
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="email" class="form-label">Adresse e-mail <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="form-input" placeholder="utilisateur@example.com">
                            @error('email')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="role" class="form-label">Rôle <span class="text-red-500">*</span></label>
                            <select name="role" id="role" required class="form-select">
                                <option value="">— Sélectionner un rôle —</option>
                                <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Étudiant</option>
                                <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Enseignant</option>
                                <option value="admin"   {{ old('role') === 'admin'   ? 'selected' : '' }}>Administrateur</option>
                            </select>
                            @error('role')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="country" class="form-label">Pays</label>
                            <input type="text" name="country" id="country" value="{{ old('country') }}"
                                   class="form-input" placeholder="Ex: Guinée, Sénégal...">
                            @error('country')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="bio" class="form-label">Biographie</label>
                            <textarea name="bio" id="bio" rows="4" class="form-input resize-none"
                                      placeholder="Courte présentation...">{{ old('bio') }}</textarea>
                            @error('bio')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mot de passe</h3>
                    </div>
                    <div class="card-body space-y-5">

                        <div>
                            <label for="password" class="form-label">Mot de passe <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" required
                                   class="form-input" placeholder="Minimum 8 caractères">
                            @error('password')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                   class="form-input" placeholder="Retapez le mot de passe">
                        </div>

                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 py-2">
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Créer l'utilisateur
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
