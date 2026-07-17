<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Controllers/Api/V1/Auth/AuthController.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Controleur HTTP gérant l'authentification et l'onboarding.
 *
 * QUEL EST SON RÔLE :
 * Exposer les endpoints publics d'inscription et de connexion.
 * Coordonner la validation de la requête HTTP, l'appel au service métier
 * et la génération du token JWT pour les requêtes futures.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Presentation Layer (Clean Architecture). Isolé dans le namespace Api/V1.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Controllers\Api\V1\Auth;

use App\Presentation\Http\Controllers\Controller;
use App\Presentation\Http\Requests\Auth\InscriptionRequest;
use App\Presentation\Http\Requests\Auth\ConnexionRequest;
use App\Presentation\Http\Resources\V1\UtilisateurResource;
use App\Domain\Utilisateur\Services\UtilisateurService;
use App\Domain\Utilisateur\DTOs\InscriptionDTO;
use Illuminate\Http\JsonResponse;
use App\Domain\Utilisateur\Enums\StatutCompte;

class AuthController extends Controller
{
    /**
     * Injecte le service utilisateur métier.
     */
    public function __construct(
        protected UtilisateurService $utilisateurService
    ) {}

    /**
     * Endpoint public d'inscription.
     * Reçoit la requête validée par InscriptionRequest.
     *
     * @param InscriptionRequest $request
     * @return JsonResponse Contient le token et les données utilisateur
     */
    public function inscrire(InscriptionRequest $request): JsonResponse
    {
        // 1. Convertit la requête HTTP en DTO métier
        $dto = InscriptionDTO::depuisTableau($request->validated());

        // 2. Appelle le service domaine d'inscription
        $utilisateur = $this->utilisateurService->inscrire($dto);

        // 3. Génère le token d'authentification direct
        // (Note : on peut l'inscrire directement au statut actif si l'activation email
        // n'est pas forcée immédiatement au premier appel, ou retourner un token restreint)
        $token = auth('api')->login($utilisateur);

        return response()->json([
            'message' => 'Inscription validée avec succès.',
            'token'   => $token,
            'type_token' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'utilisateur' => new UtilisateurResource($utilisateur),
        ], 201);
    }

    /**
     * Endpoint public de connexion.
     *
     * @param ConnexionRequest $request
     * @return JsonResponse
     */
    public function connecter(ConnexionRequest $request): JsonResponse
    {
        $donnees = $request->validated();

        // Tentative d'authentification via JWT-Auth.
        // Remarque : nous passons 'password' car le package et Eloquent cherchent
        // cette clé par défaut pour le mot de passe brut. Notre modèle Utilisateur
        // surcharge getAuthPassword() pour mapper sur 'mot_de_passe'.
        $token = auth('api')->attempt([
            'email' => $donnees['email'],
            'password' => $donnees['mot_de_passe']
        ]);

        if (!$token) {
            return response()->json([
                'message' => 'Identifiants de connexion invalides.'
            ], 401);
        }

        $utilisateur = auth('api')->user();

        // Sécurité : Vérifie si le compte est bloqué, suspendu ou en attente
        if ($utilisateur->statut->estBloque()) {
            auth('api')->logout();
            return response()->json([
                'message' => 'Accès refusé : votre compte est ' . $utilisateur->statut->label() . '.'
            ], 403);
        }

        // Met à jour l'IP et la date de connexion pour l'audit log
        $utilisateur->update([
            'derniere_connexion_le' => now(),
            'derniere_connexion_ip' => $request->ip()
        ]);

        return response()->json([
            'token'      => $token,
            'type_token' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'utilisateur' => new UtilisateurResource($utilisateur),
        ]);
    }

    /**
     * Récupère l'utilisateur actuellement connecté (Profil courant).
     *
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        $utilisateur = auth('api')->user();

        // Charge le portefeuille et le profil prestataire s'ils existent
        $utilisateur->load(['portefeuille', 'profilPrestataire']);

        return response()->json(
            new UtilisateurResource($utilisateur)
        );
    }

    /**
     * Déconnecte l'utilisateur en révoquant son token JWT.
     *
     * @return JsonResponse
     */
    public function deconnecter(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }
}
