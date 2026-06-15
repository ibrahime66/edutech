<form method="post" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    @method('put')

    <div>
        <x-input-label for="update_password_current_password" value="Mot de passe actuel" />
        <x-text-input id="update_password_current_password"
                      name="current_password"
                      type="password"
                      placeholder="••••••••"
                      autocomplete="current-password"/>
        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2"/>
    </div>

    <div>
        <x-input-label for="update_password_password" value="Nouveau mot de passe" />
        <x-text-input id="update_password_password"
                      name="password"
                      type="password"
                      placeholder="Minimum 8 caractères"
                      autocomplete="new-password"/>
        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2"/>
    </div>

    <div>
        <x-input-label for="update_password_password_confirmation" value="Confirmer le nouveau mot de passe" />
        <x-text-input id="update_password_password_confirmation"
                      name="password_confirmation"
                      type="password"
                      placeholder="Retapez le nouveau mot de passe"
                      autocomplete="new-password"/>
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2"/>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <x-primary-button>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            Mettre à jour
        </x-primary-button>

        @if (session('status') === 'password-updated')
            <p x-data="{ show: true }" x-show="show" x-transition
               x-init="setTimeout(() => show = false, 3000)"
               class="flex items-center gap-1.5 text-sm text-emerald-600 font-medium">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Mot de passe mis à jour
            </p>
        @endif
    </div>
</form>
