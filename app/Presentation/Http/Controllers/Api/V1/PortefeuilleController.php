<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Controllers/Api/V1/PortefeuilleController.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Contrôleur unifié gérant les opérations de portefeuille (solde, recharges, retraits).
 *
 * ============================================================
 */

namespace App\Presentation\Http\Controllers\Api\V1;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Paiement\Services\PaiementService;
use App\Domain\Paiement\Repositories\PaiementRepositoryInterface;
use App\Exceptions\Domain\ExceptionDomaine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PortefeuilleController extends Controller
{
    public function __construct(
        protected PaiementService $paiementService,
        protected PaiementRepositoryInterface $paiementRepository
    ) {}

    /**
     * Renvoie le solde actuel et l'historique complet des mouvements.
     * Accessible par tous les utilisateurs connectés.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $utilisateurId = auth('api')->id();
        $portefeuille = $this->paiementRepository->trouverPortefeuilleParUtilisateur($utilisateurId);

        if (!$portefeuille) {
            $portefeuille = $this->paiementRepository->initialiserPortefeuille($utilisateurId);
        }

        // Charge les transactions ordonnées par date
        $transactions = $portefeuille->transactions()->orderBy('created_at', 'desc')->get();

        return response()->json([
            'solde_disponible' => $portefeuille->solde_disponible,
            'solde_en_attente' => $portefeuille->solde_en_attente,
            'total_gagne'      => $portefeuille->total_gagne,
            'total_depense'    => $portefeuille->total_depense,
            'devise'           => $portefeuille->devise,
            'transactions'     => $transactions,
        ]);
    }

    /**
     * Initie une recharge de compte par carte bancaire.
     * Renvoie le client_secret Stripe pour que le frontend monte le formulaire Elements.
     * Accessible uniquement aux clients.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function recharger(Request $request): JsonResponse
    {
        $request->validate([
            'montant' => ['required', 'numeric', 'gt:0']
        ]);

        if (auth('api')->user()->type->value !== 'client') {
            return response()->json(['message' => 'Seuls les comptes clients peuvent être rechargés.'], 403);
        }

        try {
            $resultat = $this->paiementService->initierRecharge(
                auth('api')->id(),
                (float) $request->input('montant')
            );

            return response()->json($resultat);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Crée une demande de virement (retrait) vers le compte réel du prestataire.
     * Débite immédiatement le solde disponible.
     * Accessible uniquement aux prestataires.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function retirer(Request $request): JsonResponse
    {
        $request->validate([
            'montant' => ['required', 'numeric', 'gt:0'],
            'methode' => ['required', 'string', 'in:virement_bancaire,paypal'],
            // Coordonnées bancaires ou email PayPal requis
            'coordonnees' => ['required', 'array'],
        ]);

        if (auth('api')->user()->type->value !== 'prestataire') {
            return response()->json(['message' => 'Seuls les prestataires de services peuvent retirer des fonds.'], 403);
        }

        try {
            $retrait = $this->paiementService->demanderRetrait(
                auth('api')->id(),
                (float) $request->input('montant'),
                $request->input('methode'),
                $request->input('coordonnees')
            );

            return response()->json([
                'message' => 'Votre demande de retrait a été enregistrée et est en attente de validation.',
                'retrait_id' => $retrait->id,
                'montant_net' => $retrait->montant_net,
                'frais' => $retrait->frais,
            ], 201);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }
}
