<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Category::class);
        
        // Récupérer toutes les catégories avec leur hiérarchie
        $rootCategories = Category::with(['children' => function($query) {
            $query->orderBy('order_index');
        }])
        ->whereNull('parent_id')
        ->orderBy('order_index')
        ->get();
        
        return view('admin.categories.index', compact('rootCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Category::class);
        
        // Catégories parentes possibles (catégories racines uniquement)
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        $this->authorize('create', Category::class);
        
        $data = $request->validated();
        
        // Auto-générer le slug si non fourni
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Définir order_index si non fourni
        if (!isset($data['order_index'])) {
            $maxOrder = Category::where('parent_id', $data['parent_id'] ?? null)->max('order_index') ?? 0;
            $data['order_index'] = $maxOrder + 1;
        }
        
        // Actif par défaut
        $data['active'] = $data['active'] ?? true;
        
        $category = Category::create($data);
        
        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $this->authorize('view', $category);
        
        $category->load(['parent', 'children', 'courses']);
        
        // Statistiques
        $stats = [
            'total_courses' => $category->courses()->count(),
            'published_courses' => $category->courses()->where('status', 'published')->count(),
            'subcategories' => $category->children()->count(),
        ];
        
        return view('admin.categories.show', compact('category', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorize('update', $category);
        
        // Catégories parentes possibles (sauf elle-même et ses enfants)
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);
        
        $data = $request->validated();
        
        // Empêcher de se définir comme parent
        if (isset($data['parent_id']) && $data['parent_id'] == $category->id) {
            return back()
                ->withErrors(['parent_id' => 'Une catégorie ne peut pas être son propre parent.'])
                ->withInput();
        }
        
        $category->update($data);
        
        return redirect()
            ->route('admin.categories.show', $category)
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        
        // Vérifier si des cours utilisent cette catégorie
        if ($category->courses()->count() > 0) {
            return back()->with('error', 
                'Impossible de supprimer cette catégorie car ' . 
                $category->courses()->count() . 
                ' cours l\'utilisent. Veuillez d\'abord réassigner ces cours.');
        }
        
        // Vérifier si des sous-catégories existent
        if ($category->children()->count() > 0) {
            return back()->with('error', 
                'Impossible de supprimer cette catégorie car elle contient des sous-catégories.');
        }
        
        $category->delete();
        
        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
    
    /**
     * Réorganiser l'ordre des catégories via drag-drop
     */
    public function reorder(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        
        $request->validate([
            'categories' => 'required|array',
            'categories.*.id' => 'required|exists:categories,id',
            'categories.*.order_index' => 'required|integer',
        ]);
        
        foreach ($request->categories as $categoryData) {
            Category::where('id', $categoryData['id'])
                ->update(['order_index' => $categoryData['order_index']]);
        }
        
        return response()->json(['success' => true]);
    }
}
