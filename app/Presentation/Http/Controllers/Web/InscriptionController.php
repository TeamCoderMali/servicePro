<?php

namespace App\Presentation\Http\Controllers\Web;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Utilisateur\Services\UtilisateurService;
use App\Domain\Utilisateur\DTOs\InscriptionDTO;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InscriptionController extends Controller
{
    public function __construct(
        protected UtilisateurService $utilisateurService
    ) {}

    /**
     * Formulaire d'inscription Client.
     */
    public function showClientForm(): View
    {
        return view('auth.inscription-client');
    }

    /**
     * Traite l'inscription Client.
     */
    public function inscrireClient(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:50'],
            'nom' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:utilisateurs,email'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'mot_de_passe' => ['required', 'string', 'min:6', 'confirmed'],
            'code_parrainage' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            // Rendre le type explicite
            $donnees['type'] = TypeUtilisateur::CLIENT->value;

            $dto = InscriptionDTO::depuisTableau($donnees);

            // Création de l'utilisateur + Portefeuille automatique
            $client = $this->utilisateurService->inscrire($dto);

            // Activation automatique immédiate (évite le blocage par validation email pour les tests)
            $client->update(['statut' => StatutCompte::ACTIF->value]);

            // Créditer le client de départ fictif pour test (facultatif mais généreux pour les tests)
            $client->portefeuille->update(['solde_disponible' => 150.00]);

            return redirect()->route('inscription.succes')->with([
                'success' => 'Votre compte client a été créé et activé avec succès !',
                'type' => 'client',
                'email' => $client->email
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'inscription : ' . $e->getMessage());
        }
    }

    /**
     * Formulaire d'inscription Prestataire (KYC + Infos Pro).
     */
    public function showPrestataireForm(): View
    {
        return view('auth.inscription-prestataire');
    }

    /**
     * Traite l'inscription Prestataire.
     */
    public function inscrirePrestataire(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:50'],
            'nom' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:utilisateurs,email'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'mot_de_passe' => ['required', 'string', 'min:6', 'confirmed'],
            'code_parrainage' => ['nullable', 'string', 'max:50'],
            
            // Infos Pro (KYC)
            'biographie' => ['required', 'string', 'min:10', 'max:1000'],
            'annees_experience' => ['required', 'integer', 'min:0', 'max:60'],
            'adresse' => ['required', 'string', 'max:150'],
            'code_postal' => ['required', 'string', 'max:10'],
            'ville' => ['required', 'string', 'max:50'],
            'pays' => ['required', 'string', 'max:50'],
        ]);

        try {
            $donnees['type'] = TypeUtilisateur::PRESTATAIRE->value;

            $dto = InscriptionDTO::depuisTableau($donnees);

            // Inscription (crée l'utilisateur + portefeuille + profil prestataire vide)
            $prestataire = $this->utilisateurService->inscrire($dto);

            // Activation automatique du compte utilisateur
            $prestataire->update(['statut' => StatutCompte::ACTIF->value]);

            // Mise à jour du profil pro avec les coordonnées & mise en attente KYC
            $prestataire->profilPrestataire->update([
                'biographie' => $donnees['biographie'],
                'annees_experience' => (int) $donnees['annees_experience'],
                'adresse' => $donnees['adresse'],
                'code_postal' => $donnees['code_postal'],
                'ville' => $donnees['ville'],
                'pays' => $donnees['pays'],
                'statut_kyc' => StatutKyc::EN_ATTENTE->value,
            ]);

            return redirect()->route('inscription.succes')->with([
                'success' => 'Votre compte prestataire a été créé avec succès ! Votre dossier KYC est maintenant en attente de vérification par l\'administration.',
                'type' => 'prestataire',
                'email' => $prestataire->email
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'inscription : ' . $e->getMessage());
        }
    }

    /**
     * Page de succès après inscription.
     */
    public function succes(): View
    {
        if (!session('success')) {
            return redirect('/');
        }
        return view('auth.inscription-succes');
    }
}
