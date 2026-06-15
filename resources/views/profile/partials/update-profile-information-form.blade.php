<form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('patch')

    {{-- Avatar --}}
    <div>
        <x-input-label value="Photo de profil" />
        <div class="flex items-center gap-5 mt-2">
            <div class="relative flex-shrink-0 group">
                <img id="avatar-preview"
                     src="{{ $user->avatar_url }}"
                     alt="{{ $user->name }}"
                     class="w-20 h-20 rounded-2xl object-cover ring-2 ring-slate-100 shadow-sm">
                <label for="avatar"
                       class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer"
                       aria-label="Changer la photo">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </label>
            </div>
            <div class="flex-1">
                <input type="file"
                       name="avatar"
                       id="avatar"
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="block w-full text-sm text-slate-500 dark:text-slate-400
                              file:mr-3 file:py-2 file:px-4
                              file:rounded-xl file:border-0
                              file:text-sm file:font-semibold
                              file:bg-indigo-50 dark:file:bg-indigo-900/30 file:text-indigo-700 dark:file:text-indigo-400
                              hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900/50 cursor-pointer transition-all">
                <p class="form-hint mt-1.5">JPEG, PNG, WEBP — max 2 Mo</p>
                <x-input-error :messages="$errors->get('avatar')" class="mt-2"/>
            </div>
        </div>
    </div>

    {{-- Name + Country (2 colonnes) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <x-input-label for="name" value="Nom complet *" />
            <x-text-input id="name" name="name" type="text"
                          :value="old('name', $user->name)"
                          required autofocus autocomplete="name"
                          placeholder="Votre nom complet"/>
            <x-input-error :messages="$errors->get('name')" class="mt-2"/>
        </div>
        <div>
            <x-input-label for="country" value="Pays" />
            <x-text-input id="country" name="country" type="text"
                          :value="old('country', $user->country)"
                          placeholder="Sénégal, Côte d'Ivoire..."
                          maxlength="100"/>
            <x-input-error :messages="$errors->get('country')" class="mt-2"/>
        </div>
    </div>

    {{-- Email --}}
    <div>
        <x-input-label for="email" value="Adresse e-mail *" />
        <x-text-input id="email" name="email" type="email"
                      :value="old('email', $user->email)"
                      required autocomplete="username"
                      placeholder="votre@email.com"/>
        <x-input-error :messages="$errors->get('email')" class="mt-2"/>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2 flex items-start gap-3 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800 rounded-xl">
                <svg class="h-4 w-4 text-amber-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div class="flex-1">
                    <p class="text-sm text-amber-800 dark:text-amber-300">
                        Votre adresse e-mail n'est pas encore vérifiée.
                        <button form="send-verification"
                                class="underline font-semibold hover:text-amber-900 dark:hover:text-amber-200 transition-colors">
                            Renvoyer l'e-mail
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1 text-xs text-emerald-700 dark:text-emerald-400 font-medium">Lien de vérification envoyé !</p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Bio --}}
    <div>
        <x-input-label for="bio" value="Biographie" />
        <textarea id="bio" name="bio" rows="3" maxlength="1000"
                  placeholder="Parlez-nous de vous, de votre parcours..."
                  class="form-input resize-none mt-0">{{ old('bio', $user->bio) }}</textarea>
        <p class="form-hint">Maximum 1000 caractères</p>
        <x-input-error :messages="$errors->get('bio')" class="mt-2"/>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-4 pt-2">
        <x-primary-button>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Enregistrer
        </x-primary-button>

        @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition
               x-init="setTimeout(() => show = false, 3000)"
               class="flex items-center gap-1.5 text-sm text-emerald-600 font-medium">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Profil mis à jour
            </p>
        @endif
    </div>
</form>

@push('scripts')
<script>
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => { document.getElementById('avatar-preview').src = e.target.result; };
    reader.readAsDataURL(file);
});
</script>
@endpush
