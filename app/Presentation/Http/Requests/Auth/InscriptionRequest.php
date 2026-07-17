<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Requests/Auth/InscriptionRequest.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gère la validation des entrées pour l'inscription d'un utilisateur.
 * C'est le premier point de défense (sécurité/validation).
 *
 * QUEL EST SON RÔLE :
 * Intercepter la requête HTTP, valider les types de champs, s'assurer
 * de l'absence de doublons dans l'email, et rejeter les mots de passe trop simples.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Form Request Pattern de Laravel. Permet de vider le code de validation
 * en dehors du contrôleur pour respecter SRP (SOLID).
 *
 * ============================================================
 */

namespace App\Presentation\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class InscriptionRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette requête.
     * Pour une inscription, tout le monde (visiteur) est autorisé.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Définit les règles de validation applicables aux données.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'prenom'        => ['required', 'string', 'max:100'],
            'nom'           => ['required', 'string', 'max:100'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:utilisateurs,email'],
            'telephone'     => ['nullable', 'string', 'max:20', 'unique:utilisateurs,telephone'],
            // Mot de passe fort : min 8 caractères, au moins une lettre, un chiffre
            'mot_de_passe'  => ['required', 'string', Password::min(8)->letters()->numbers()],
            'type'          => ['required', 'string', 'in:client,prestataire'],
            'code_parrainage' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * Messages d'erreur personnalisés traduits en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Cette adresse email est déjà associée à un compte.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà associé à un compte.',
            'type.in' => 'Le rôle choisi doit être soit client, soit prestataire.',
        ];
    }
}
