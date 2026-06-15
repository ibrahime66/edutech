<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Confirmer votre mot de passe</h2>
        <p class="text-sm text-gray-600 mt-1">
            Ceci est une zone sécurisée de l'application. Veuillez confirmer votre mot de passe avant de continuer.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="Entrez votre mot de passe" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Confirmer
            </x-primary-button>
        </div>

        <div class="mt-4 text-center text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 underline">
                Retour
            </a>
        </div>
    </form>
</x-guest-layout>
