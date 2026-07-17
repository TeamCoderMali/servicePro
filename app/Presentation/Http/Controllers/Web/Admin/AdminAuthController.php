<?php

namespace App\Presentation\Http\Controllers\Web\Admin;

use App\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion admin.
     *
     * @return View|RedirectResponse
     */
    public function showLogin(): View|RedirectResponse
    {
        if (auth('web')->check() && auth('web')->user()->type->estAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Traite la demande de connexion.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Essaye de se connecter via le guard web (session)
        // Remarque : Le mot de passe dans Utilisateur est 'mot_de_passe'.
        // Mais Auth::attempt s'attend à 'password' qu'il va hacher/vérifier par défaut.
        // Notre modèle Utilisateur gère getAuthPassword() correctement.
        if (auth('web')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password']
        ])) {
            $user = auth('web')->user();

            if ($user->type->estAdmin()) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Bienvenue sur la console d\'administration, ' . $user->prenom . ' !');
            }

            // Déconnecte si pas admin
            auth('web')->logout();
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à un compte administrateur actif.',
        ])->onlyInput('email');
    }

    /**
     * Déconnecte l'administrateur.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        auth('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Vous avez été déconnecté de la console.');
    }
}
