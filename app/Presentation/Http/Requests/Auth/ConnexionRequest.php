<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Requests/Auth/ConnexionRequest.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Valide les entrées d'authentification (email/password).
 *
 * ============================================================
 */

namespace App\Presentation\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ConnexionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'        => ['required', 'string', 'email'],
            'mot_de_passe' => ['required', 'string'],
        ];
    }
}
