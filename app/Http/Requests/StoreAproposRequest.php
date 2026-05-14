<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAproposRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'photo1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'photo2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'description1' => 'nullable|string|max:1000',
            'description2' => 'nullable|string|max:1000',
            'etat' => 'required|string|in:Actif,Inactif',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre du apropos est requis.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'titre.string' => 'Le titre doit étre des chaines de caractère.',
            'photo1.image' => 'Le fichier photo1 doit être une image.',
            'photo1.mimes' => 'Le fichier photo1 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo1.max' => 'Le fichier photo1 ne peut pas dépasser 8MB.',
            'photo2.image' => 'Le fichier photo2 doit être une image.',
            'photo2.mimes' => 'Le fichier photo2 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo2.max' => 'Le fichier photo2 ne peut pas dépasser 8MB.',
            'description1.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'description1.string' => 'La description doit étre des chaines de caractère.',
            'description2.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'description2.string' => 'La description doit étre des chaines de caractère.',
            'etat.required' => 'L\'état du apropos est requis.',
            'etat.in' => 'L\'état doit être Actif ou Inactif.',
        ];
    }
}
