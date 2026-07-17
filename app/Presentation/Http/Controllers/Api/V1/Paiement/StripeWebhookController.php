<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Controllers/Api/V1/Paiement/StripeWebhookController.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Reçoit les notifications d'événements asynchrones envoyées par Stripe.
 *
 * QUEL EST SON RÔLE :
 * Valider la signature du webhook Stripe (sécurité anti-usurpation),
 * et diriger l'événement de succès (payment_intent.succeeded) vers le service
 * de recharge du portefeuille client.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Controllers\Api\V1\Paiement;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Paiement\Services\PaiementService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function __construct(
        protected PaiementService $paiementService
    ) {}

    /**
     * Reçoit le webhook Stripe en POST.
     *
     * @param Request $request
     * @return Response
     */
    public function traiterWebhook(Request $request): Response
    {
        $payload = $request->getContent();
        $signatureHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('plateforme.paiement.stripe.webhook_secret');

        try {
            // 1. Valide la signature de l'événement Stripe
            $evenement = Webhook::constructEvent(
                $payload,
                $signatureHeader,
                $webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            // Payload invalide
            return response('Payload invalide', 400);
        } catch (SignatureVerificationException $e) {
            // Signature invalide (tentative d'usurpation)
            return response('Signature invalide', 400);
        }

        // 2. Traitement selon le type d'événement
        switch ($evenement->type) {
            case 'payment_intent.succeeded':
                $paymentIntent = $evenement->data->object;
                // Si la recharge concerne notre portefeuille virtuel
                if (isset($paymentIntent->metadata->type_operation) && $paymentIntent->metadata->type_operation === 'recharge_portefeuille') {
                    $this->paiementService->completerRechargeStripe(
                        $paymentIntent->id,
                        (array) $paymentIntent
                    );
                }
                break;

            case 'payment_intent.payment_failed':
                // On pourrait logger l'échec ou envoyer un email automatique au client
                break;
        }

        return response('Webhook traité avec succès', 200);
    }
}
