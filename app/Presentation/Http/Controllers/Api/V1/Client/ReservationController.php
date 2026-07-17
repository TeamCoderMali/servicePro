<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Controllers/Api/V1/Client/ReservationController.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Contrôleur gérant les réservations côté client.
 *
 * QUEL EST SON RÔLE :
 * Exposer les actions de réservation (reserver, annuler, valider)
 * et de consultation de l'historique client.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Controllers\Api\V1\Client;

use App\Presentation\Http\Controllers\Controller;
use App\Presentation\Http\Requests\Client\CreerReservationRequest;
use App\Presentation\Http\Resources\V1\ReservationResource;
use App\Domain\Reservation\Services\ReservationService;
use App\Domain\Reservation\DTOs\ReservationDTO;
use App\Domain\Reservation\Repositories\ReservationRepositoryInterface;
use App\Exceptions\Domain\ExceptionDomaine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService,
        protected ReservationRepositoryInterface $reservationRepository
    ) {}

    /**
     * Obtient la liste des réservations du client connecté.
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $clientId = auth('api')->id();
        $statuts = $request->has('statuts') ? explode(',', $request->query('statuts')) : [];

        $reservations = $this->reservationRepository->obtenirPourClient($clientId, $statuts);

        return response()->json(
            ReservationResource::collection($reservations)
        );
    }

    /**
     * Affiche les détails d'une réservation spécifique.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $reservation = $this->reservationRepository->trouverParId($id);

        if (!$reservation) {
            return response()->json(['message' => 'Réservation introuvable.'], 404);
        }

        // Sécurité : Un client ne peut voir que ses propres réservations
        if ($reservation->client_id !== auth('api')->id()) {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        return response()->json(new ReservationResource($reservation));
    }

    /**
     * Endpoint de création de réservation.
     * Débite et bloque le montant total en Escrow.
     *
     * @param CreerReservationRequest $request
     * @return JsonResponse
     */
    public function store(CreerReservationRequest $request): JsonResponse
    {
        try {
            $dto = ReservationDTO::depuisTableau($request->validated(), auth('api')->id());

            $reservation = $this->reservationService->reserver($dto);

            return response()->json([
                'message' => 'La réservation a été créée et est en attente d\'acceptation.',
                'reservation' => new ReservationResource($reservation)
            ], 201);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Valide le service et débloque les fonds en escrow vers le prestataire.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function valider(string $id): JsonResponse
    {
        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->client_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            $this->reservationService->validerPrestation($id);

            return response()->json([
                'message' => 'La prestation a été validée avec succès. Les fonds ont été transférés.'
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }

    /**
     * Annule une réservation active côté client.
     *
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function annuler(string $id, Request $request): JsonResponse
    {
        $request->validate([
            'motif' => ['required', 'string', 'max:500']
        ]);

        try {
            $reservation = $this->reservationRepository->trouverParId($id);
            if (!$reservation || $reservation->client_id !== auth('api')->id()) {
                return response()->json(['message' => 'Réservation introuvable ou non autorisée.'], 403);
            }

            $this->reservationService->annulerReservation($id, auth('api')->id(), $request->input('motif'));

            return response()->json([
                'message' => 'La réservation a été annulée. Remboursement traité selon nos CGU.'
            ]);
        } catch (ExceptionDomaine $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'code_erreur' => $e->getCodeErreur()
            ], $e->getCodeHttp());
        }
    }
}
