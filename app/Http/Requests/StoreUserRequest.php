<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'photo1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'photo2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'tel1' => 'nullable|string|max:30',
            'tel2' => 'nullable|string|max:30',
            'email' => 'required|email|max:255',
            // 'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:Admin,Equipe',
            'poste' => 'nullable|string|max:255',
            'etat' => 'required|string|in:Actif,Inactif',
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
            'adresse.required' => 'L\'adresse est requis.',
            'adresse.string' => 'Le doit étre chaine de caractére.',
            'adresse.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est requis.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'description.string' => 'La description doit étre des chaines de caractère.',
            'photo1.image' => 'Le fichier photo1 doit être une image.',
            'photo1.mimes' => 'Le fichier photo1 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo1.max' => 'Le fichier photo1 ne peut pas dépasser 8MB.',
            'photo2.image' => 'Le fichier photo2 doit être une image.',
            'photo2.mimes' => 'Le fichier photo2 doit être de type: jpeg, png, jpg, gif, webp.',
            'photo2.max' => 'Le fichier photo2 ne peut pas dépasser 8MB.',
            'tel1.max' => 'Le numéro telephone ne peut pas dépasser 30 chiffres.',
            'tel2.max' => 'Le numéro telephone ne peut pas dépasser 30 chiffres.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être au format valide.',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères.',
            // 'email.unique' => 'Cet email est déjà utilisé.',
            // 'password.required' => 'Le mot de passe est requis.',
            // 'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            // 'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'role.required' => 'Le role est requis.',
            'role.in' => 'Le role doit être Admine, Equipe',
            'poste.string' => 'Le poste doit étre chaine de caractére.',
            'poste.max' => 'Le poste ne peut pas dépasser 255 caractères.',
            'etat.required' => 'L\'état de l\'utilisateur est requis.',
            'etat.in' => 'L\'état doit être Actif ou Inactif.',
        ];
    }
}
