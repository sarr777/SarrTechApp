<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceReaRequest extends FormRequest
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
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string|max:1000',
            'photo1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'photo2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'date' => 'nullable|date',
            'type' => 'sometimes|required|string|in:Realisation,Service',
            'technologie' => 'nullable|string|max:255',
            'etat' => 'sometimes|required|string|in:Actif,Inactif',
            'niveau' => 'nullable|string|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit étre chaine de caractére.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'technologie.string' => 'Le technologie doit étre chaine de caractére.',
            'technologie.max' => 'Le technologie ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est requis.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'description.string' => 'La description doit étre des chaines de caractère.',
            'photo1.image' => 'Le fichier photo1 doit être une image.',
            'photo1.mimes' => 'Le fichier photo1 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo1.max' => 'Le fichier photo1 ne peut pas dépasser 8MB.',
            'photo2.image' => 'Le fichier photo2 doit être une image.',
            'photo2.mimes' => 'Le fichier photo2 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo2.max' => 'Le fichier photo2 ne peut pas dépasser 8MB.',
            'date.date' => 'La date doit étre type date.',
            'type.required' => 'Le type est requis.',
            'type.in' => 'Le type doit être Realisation, Service',
            'niveau.max' => 'Le niveau ne peut pas dépasser 100 caractères.',
            'etat.required' => 'L\'état de l\'utilisateur est requis.',
            'etat.in' => 'L\'état doit être Actif ou Inactif.',
        ];
    }
}
