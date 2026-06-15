<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        
        $query = User::query();
        
        // Recherche par nom ou email
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filtre par rôle
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }
        
        // Filtre par statut (actif/suspendu)
        if ($request->has('deleted')) {
            if ($request->input('deleted') === 'only') {
                $query->onlyTrashed();
            } elseif ($request->input('deleted') === 'with') {
                $query->withTrashed();
            }
        }
        
        $users = $query->latest()->paginate(20)->withQueryString();
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', User::class);
        
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $this->authorize('create', User::class);
        
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['email_verified_at'] = now();
        
        $user = User::create($data);
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);
        
        $user->load(['enrollments.course', 'courses', 'enrollments' => function($query) {
            $query->latest('enrolled_at');
        }]);
        
        // Stats pour l'utilisateur
        $stats = [
            'total_enrollments' => $user->enrollments()->count(),
            'completed_courses' => $user->enrollments()->whereNotNull('completed_at')->count(),
            'courses_created' => $user->courses()->count(),
            'published_courses' => $user->courses()->where('status', 'published')->count(),
        ];
        
        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);
        
        $data = $request->validated();
        
        // Mettre à jour le mot de passe seulement s'il est fourni
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        
        // Log si changement de rôle
        if ($user->role !== $data['role']) {
            \Log::info('Role changed', [
                'user_id' => $user->id,
                'old_role' => $user->role,
                'new_role' => $data['role'],
                'changed_by' => auth()->id(),
            ]);
        }
        
        $user->update($data);
        
        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        $user->delete();
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur suspendu avec succès.');
    }
    
    /**
     * Restore a soft-deleted user.
     */
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        $this->authorize('restore', $user);
        
        $user->restore();
        
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur réactivé avec succès.');
    }
}
