<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.index') }}"
                   class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                   aria-label="Retour">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Détails du compte</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Éditer
                </a>
                @if(auth()->id() !== $user->id && !$user->trashed())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                          onsubmit="return confirm('Suspendre cet utilisateur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-xl hover:bg-red-700 transition-colors">
                            Suspendre
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Profil -->
            <div class="card">
                <div class="card-body">
                    <div class="flex items-start gap-6">
                        <img src="{{ $user->avatar_url }}"
                             alt="{{ $user->name }}"
                             class="h-20 w-20 rounded-2xl object-cover flex-shrink-0 ring-2 ring-slate-100 dark:ring-slate-700">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                                <span class="badge
                                    @if($user->role === 'admin') badge-purple
                                    @elseif($user->role === 'teacher') badge-info
                                    @else badge-success @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                                @if($user->trashed())
                                    <span class="badge badge-danger">Suspendu</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">{{ $user->email }}</p>
                            @if($user->country)
                                <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">🌍 {{ $user->country }}</p>
                            @endif
                            <p class="text-xs text-slate-400 dark:text-slate-500">
                                Inscrit le {{ $user->created_at->format('d/m/Y') }}
                                @if($user->last_login_at)
                                    · Dernière connexion : {{ $user->last_login_at->format('d/m/Y H:i') }}
                                @endif
                            </p>
                            @if($user->bio)
                                <div class="mt-4 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $user->bio }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @if($user->role === 'student' || $user->role === 'teacher')
                    <div class="card-hover p-5 text-center">
                        <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_enrollments'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $user->role === 'student' ? 'Cours inscrits' : 'Total inscriptions' }}</p>
                    </div>
                @endif
                @if($user->role === 'student')
                    <div class="card-hover p-5 text-center">
                        <p class="text-3xl font-bold text-emerald-600">{{ $stats['completed_courses'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Cours terminés</p>
                    </div>
                @endif
                @if($user->role === 'teacher')
                    <div class="card-hover p-5 text-center">
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['courses_created'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Cours créés</p>
                    </div>
                    <div class="card-hover p-5 text-center">
                        <p class="text-3xl font-bold text-purple-600">{{ $stats['published_courses'] }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Cours publiés</p>
                    </div>
                @endif
            </div>

            <!-- Cours de l'enseignant -->
            @if($user->role === 'teacher' && $user->courses->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours créés ({{ $user->courses->count() }})</h3>
                    </div>
                    <div class="card-body space-y-2">
                        @foreach($user->courses as $course)
                            <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $course->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Créé le {{ $course->created_at->format('d/m/Y') }}</p>
                                </div>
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
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Inscriptions de l'étudiant -->
            @if($user->role === 'student' && $user->enrollments->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Cours suivis ({{ $user->enrollments->count() }})</h3>
                    </div>
                    <div class="card-body space-y-2">
                        @foreach($user->enrollments as $enrollment)
                            <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $enrollment->course->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Inscrit le {{ $enrollment->enrolled_at->format('d/m/Y') }}
                                        @if($enrollment->completed_at)
                                            · Terminé le {{ $enrollment->completed_at->format('d/m/Y') }}
                                        @endif
                                    </p>
                                </div>
                                @if($enrollment->completed_at)
                                    <span class="badge badge-success">Terminé</span>
                                @else
                                    <span class="badge badge-info">En cours</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
