<?php

namespace App\Presentation\Http\Controllers\Web;

use App\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion client/prestataire.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (auth('web')->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Connecte le client ou prestataire.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (auth('web')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password']
        ])) {
            $user = auth('web')->user();

            // S'assurer que ce n'est pas un admin (les admins se connectent via /admin/login)
            if ($user->type->value === 'client' || $user->type->value === 'prestataire') {
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Bienvenue sur votre espace, ' . $user->prenom . ' !');
            }

            // Si c'est un admin, on le déconnecte du guard web standard
            auth('web')->logout();
            return back()->withErrors([
                'email' => 'Veuillez utiliser l\'espace administration pour vous connecter.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis sont incorrects.',
        ])->onlyInput('email');
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function logout(Request $request): RedirectResponse
    {
        auth('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
