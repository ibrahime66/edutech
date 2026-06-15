<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by CoursePolicy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $courseId = $this->route('course')?->id;
        
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:50'],
            'category_id' => ['required', 'exists:categories,id'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'language' => ['required', 'string', 'max:50'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'duration_hours' => ['nullable', 'integer', 'min:1', 'max:500'],
            'thumbnail' => [
                $this->isMethod('POST') ? 'nullable' : 'sometimes',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048', // 2MB max
            ],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'description' => 'description',
            'category_id' => 'catégorie',
            'level' => 'niveau',
            'language' => 'langue',
            'price' => 'prix',
            'duration_hours' => 'durée estimée',
            'thumbnail' => 'image de couverture',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 50 caractères.',
            'category_id.required' => 'Veuillez sélectionner une catégorie.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'level.required' => 'Le niveau est obligatoire.',
            'level.in' => 'Le niveau doit être Débutant, Intermédiaire ou Avancé.',
            'language.required' => 'La langue est obligatoire.',
            'thumbnail.image' => 'Le fichier doit être une image.',
            'thumbnail.mimes' => 'L\'image doit être au format JPEG, PNG, JPG ou WEBP.',
            'thumbnail.max' => 'L\'image ne peut pas dépasser 2 Mo.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'duration_hours.integer' => 'La durée doit être un nombre entier.',
            'duration_hours.min' => 'La durée doit être d\'au moins 1 heure.',
        ];
    }
}
