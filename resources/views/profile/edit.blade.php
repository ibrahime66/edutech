<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Mon profil</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Gérez vos informations personnelles et la sécurité de votre compte</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Infos profil -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Informations personnelles</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Mettez à jour votre photo et vos informations de profil</p>
                    </div>
                    <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mot de passe</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Utilisez un mot de passe long et aléatoire pour sécuriser votre compte</p>
                    </div>
                    <div class="w-8 h-8 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Zone danger -->
            <div class="card border border-red-100 dark:border-red-900/50">
                <div class="card-header bg-red-50/50 dark:bg-red-900/10 rounded-t-2xl">
                    <div>
                        <h3 class="text-sm font-semibold text-red-700 dark:text-red-400">Zone de danger</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Suppression définitive de votre compte</p>
                    </div>
                    <div class="w-8 h-8 bg-red-50 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
