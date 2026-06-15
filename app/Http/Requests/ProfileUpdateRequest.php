<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'bio'     => ['nullable', 'string', 'max:1000'],
            'country' => ['nullable', 'string', 'max:100'],
            'avatar'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required'   => 'Le nom est obligatoire.',
            'name.max'        => 'Le nom ne peut pas dépasser 255 caractères.',
            'email.required'  => 'L\'adresse e-mail est obligatoire.',
            'email.email'     => 'L\'adresse e-mail doit être valide.',
            'email.unique'    => 'Cette adresse e-mail est déjà utilisée.',
            'bio.max'         => 'La biographie ne peut pas dépasser 1000 caractères.',
            'country.max'     => 'Le pays ne peut pas dépasser 100 caractères.',
            'avatar.image'    => 'Le fichier doit être une image.',
            'avatar.mimes'    => 'L\'image doit être au format JPEG, PNG, JPG ou WEBP.',
            'avatar.max'      => 'L\'image ne peut pas dépasser 2 Mo.',
        ];
    }
}
