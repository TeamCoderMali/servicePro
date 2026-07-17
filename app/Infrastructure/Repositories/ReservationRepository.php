<?php

/**
 * ============================================================
 * FICHIER : app/Infrastructure/Repositories/ReservationRepository.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Réalise le stockage et les requêtes SQL complexes pour l'entité
 * Reservation via Eloquent.
 *
 * ============================================================
 */

namespace App\Infrastructure\Repositories;

use App\Domain\Reservation\Repositories\ReservationRepositoryInterface;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Reservation\Enums\StatutReservation;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ReservationRepository implements ReservationRepositoryInterface
{
    public function trouverParId(string $id): ?Reservation
    {
        return Reservation::with(['client', 'prestataire', 'service', 'coupon'])->find($id);
    }

    public function trouverParReference(string $reference): ?Reservation
    {
        return Reservation::where('reference', $reference)->first();
    }

    public function sauvegarder(array $donnees): Reservation
    {
        if (!isset($donnees['id'])) {
            $donnees['id'] = (string) Str::ulid();
        }

        if (!isset($donnees['reference'])) {
            // Génère une référence du type : RES-AAAA-XXXXXX
            $donnees['reference'] = 'RES-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        return Reservation::updateOrCreate(
            ['id' => $donnees['id']],
            $donnees
        );
    }

    public function obtenirPourClient(string $clientId, array $statuts = []): Collection
    {
        $requete = Reservation::where('client_id', $clientId)
            ->with(['prestataire', 'service'])
            ->orderBy('planifie_le', 'desc');

        if (!empty($statuts)) {
            $requete->whereIn('statut', $statuts);
        }

        return $requete->get();
    }

    public function obtenirPourPrestataire(string $prestataireId, array $statuts = []): Collection
    {
        $requete = Reservation::where('prestataire_id', $prestataireId)
            ->with(['client', 'service'])
            ->orderBy('planifie_le', 'desc');

        if (!empty($statuts)) {
            $requete->whereIn('statut', $statuts);
        }

        return $requete->get();
    }

    public function obtenirReservationsATerminerAutomatiquement(int $heuresDelai): Collection
    {
        $limite = now()->subHours($heuresDelai);

        // Récupère les réservations "terminees" par le prestataire mais pas encore
        // validées par le client, dont la fin effective dépasse la limite configurée.
        return Reservation::where('statut', StatutReservation::TERMINE)
            ->where('fin_effective_le', '<=', $limite)
            ->get();
    }
}
