<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Controllers/Api/V1/Prestataire/ReservationPrestataireController.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gère les actions sur les réservations côté prestataire.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Controllers\Api\V1\Prestataire;

use App\Presentation\Http\Controllers\Controller;
use App\Presentation\Http\Resources\V1\ReservationResource;
use App\Domain\Reservation\Repositories\ReservationRepositoryInterface;
use App\Domain\Reservation\Services\ReservationService;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Exceptions\Domain\ExceptionDomaine;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReservationPrestataireController extends Controller
{
    public function __construct(
        protected ReservationRepositoryInterface $reservationRepository,
        protected ReservationService $reservationService
    ) {}

    /**
     * Liste toutes les réservations reçues par le prestataire connecté.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $prestataireId = auth('api')->id();
        $statuts = $request->has('statuts') ? explode(',', $request->query('statuts')) : [];

        $reservations = $this->reservationRepository->obtenirPourPrestataire($prestataireId, $statuts);

        return response()->json(
            ReservationResource::collection($reservations)
        );
    }

    /**
     * Accepte la demande de réservation entrante.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function accepter(string $id): JsonResponse
    {
        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->prestataire_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            $reservation->accepter();

            return response()->json([
                'message' => 'Demande de service confirmée avec succès.',
                'reservation' => new ReservationResource($reservation)
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Refuse la demande de réservation entrante.
     * Rembourse automatiquement le client.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function refuser(string $id): JsonResponse
    {
        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->prestataire_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            DB::transaction(function () use ($reservation) {
                // 1. Refuse
                $reservation->refuser();

                // 2. Rembourse le client à 100% (libère et retourne l'escrow)
                $portefeuilleClient = $reservation->client->portefeuille;
                if ($portefeuilleClient) {
                    $portefeuilleClient->rembourserDepuisEscrow(
                        $reservation->montant_total,
                        TypeTransaction::REMBOURSEMENT,
                        "Remboursement suite au refus du prestataire (Réf: {$reservation->reference})",
                        $reservation
                    );
                }
            });

            return response()->json([
                'message' => 'Demande de service refusée. Le client a été remboursé.'
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Démarre la prestation.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function demarrer(string $id): JsonResponse
    {
        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->prestataire_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            $reservation->demarrer();

            return response()->json([
                'message' => 'Prestation démarrée. Le client a été notifié.',
                'reservation' => new ReservationResource($reservation)
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Termine la prestation. Déclenche le timer de validation automatique.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function terminer(string $id): JsonResponse
    {
        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->prestataire_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            $reservation->terminer();

            return response()->json([
                'message' => 'Prestation complétée. En attente de validation client.',
                'reservation' => new ReservationResource($reservation)
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }
}
