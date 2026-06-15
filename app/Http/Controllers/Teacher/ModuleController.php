<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Store a newly created module.
     */
    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration_minutes' => 'nullable|integer|min:1|max:1000',
        ], [
            'title.required' => 'Le titre du module est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'duration_minutes.integer' => 'La durée doit être un nombre entier.',
            'duration_minutes.min' => 'La durée doit être d\'au moins 1 minute.',
        ]);
        
        // Déterminer l'ordre du module
        $maxOrder = $course->modules()->max('order_index') ?? -1;
        $validated['order_index'] = $maxOrder + 1;
        $validated['course_id'] = $course->id;
        
        $module = Module::create($validated);
        
        return back()->with('success', 'Module ajouté avec succès.');
    }

    /**
     * Update the specified module.
     */
    public function update(Request $request, Course $course, Module $module)
    {
        $this->authorize('update', $course);
        
        // Vérifier que le module appartient bien au cours
        if ($module->course_id !== $course->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration_minutes' => 'nullable|integer|min:1|max:1000',
        ], [
            'title.required' => 'Le titre du module est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'duration_minutes.integer' => 'La durée doit être un nombre entier.',
            'duration_minutes.min' => 'La durée doit être d\'au moins 1 minute.',
        ]);
        
        $module->update($validated);
        
        return back()->with('success', 'Module mis à jour avec succès.');
    }

    /**
     * Remove the specified module.
     */
    public function destroy(Course $course, Module $module)
    {
        $this->authorize('update', $course);
        
        // Vérifier que le module appartient bien au cours
        if ($module->course_id !== $course->id) {
            abort(403);
        }
        
        $module->delete();
        
        return back()->with('success', 'Module supprimé avec succès.');
    }

    /**
     * Reorder modules.
     */
    public function reorder(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        
        $validated = $request->validate([
            'modules' => 'required|array',
            'modules.*.id' => 'required|exists:modules,id',
            'modules.*.order_index' => 'required|integer|min:0',
        ]);
        
        foreach ($validated['modules'] as $moduleData) {
            Module::where('id', $moduleData['id'])
                ->where('course_id', $course->id)
                ->update(['order_index' => $moduleData['order_index']]);
        }
        
        return response()->json(['success' => true]);
    }
}
