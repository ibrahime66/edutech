<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Gestion des utilisateurs</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $users->total() }} utilisateurs au total</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvel utilisateur
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Filtres -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.users.index') }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                            <!-- Search -->
                            <div class="lg:col-span-1">
                                <label for="search" class="form-label">Recherche</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                    <input type="text"
                                           id="search"
                                           name="search"
                                           value="{{ request('search') }}"
                                           placeholder="Nom ou email..."
                                           class="form-input pl-10">
                                </div>
                            </div>

                            <!-- Rôle -->
                            <div>
                                <label for="role" class="form-label">Rôle</label>
                                <select name="role" id="role" class="form-select">
                                    <option value="">Tous les rôles</option>
                                    <option value="student"  {{ request('role') === 'student'  ? 'selected' : '' }}>Étudiant</option>
                                    <option value="teacher"  {{ request('role') === 'teacher'  ? 'selected' : '' }}>Enseignant</option>
                                    <option value="admin"    {{ request('role') === 'admin'    ? 'selected' : '' }}>Administrateur</option>
                                </select>
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="deleted" class="form-label">Statut</label>
                                <select name="deleted" id="deleted" class="form-select">
                                    <option value="">Actifs uniquement</option>
                                    <option value="with" {{ request('deleted') === 'with' ? 'selected' : '' }}>Tous</option>
                                    <option value="only" {{ request('deleted') === 'only' ? 'selected' : '' }}>Suspendus uniquement</option>
                                </select>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-end gap-2">
                                <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                    Filtrer
                                </button>
                                <a href="{{ route('admin.users.index') }}"
                                   class="inline-flex items-center justify-center px-3 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-sm font-medium rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                                   title="Réinitialiser les filtres">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card">
                @if($users->count() > 0)
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Rôle</th>
                                    <th class="hidden md:table-cell">Pays</th>
                                    <th class="hidden lg:table-cell">Inscription</th>
                                    <th>Statut</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($users as $user)
                                    <tr class="{{ $user->trashed() ? 'opacity-60 bg-slate-50/50' : '' }}">

                                        <!-- Utilisateur -->
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $user->avatar_url }}"
                                                     alt="{{ $user->name }}"
                                                     class="h-9 w-9 rounded-full object-cover flex-shrink-0 ring-1 ring-slate-100">
                                                <div>
                                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</div>
                                                    <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Rôle -->
                                        <td>
                                            <span class="badge
                                                @if($user->role === 'admin')   badge-purple
                                                @elseif($user->role === 'teacher') badge-info
                                                @else badge-success @endif">
                                                @if($user->role === 'admin')
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                @elseif($user->role === 'teacher')
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                @else
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                @endif
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>

                                        <!-- Pays -->
                                        <td class="hidden md:table-cell text-slate-500">{{ $user->country ?? '—' }}</td>

                                        <!-- Inscription -->
                                        <td class="hidden lg:table-cell text-slate-500">{{ $user->created_at->format('d/m/Y') }}</td>

                                        <!-- Statut -->
                                        <td>
                                            @if($user->trashed())
                                                <span class="badge badge-danger">Suspendu</span>
                                            @else
                                                <span class="badge badge-success">Actif</span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td>
                                            <div class="flex items-center justify-end gap-1">

                                                <!-- Voir -->
                                                <a href="{{ route('admin.users.show', $user) }}"
                                                   class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-150"
                                                   title="Voir les détails">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>

                                                @if(!$user->trashed())
                                                    <!-- Éditer -->
                                                    <a href="{{ route('admin.users.edit', $user) }}"
                                                       class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-150"
                                                       title="Modifier">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </a>

                                                    <!-- Suspendre -->
                                                    @if(auth()->id() !== $user->id)
                                                        <form method="POST"
                                                              action="{{ route('admin.users.destroy', $user) }}"
                                                              class="inline"
                                                              onsubmit="return confirm('Suspendre cet utilisateur ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-150"
                                                                    title="Suspendre">
                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <!-- Réactiver -->
                                                    <form method="POST"
                                                          action="{{ route('admin.users.restore', $user->id) }}"
                                                          class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors"
                                                                title="Réactiver">
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                            </svg>
                                                            Réactiver
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                        {{ $users->links() }}
                    </div>

                @else
                    <div class="empty-state">
                        <div class="empty-state-icon bg-slate-100 mx-auto">
                            <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-700">Aucun utilisateur trouvé</p>
                        <p class="text-xs text-slate-400 mt-1">Essayez de modifier vos critères de recherche</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
