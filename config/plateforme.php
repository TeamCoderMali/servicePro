<?php

/**
 * ============================================================
 * FICHIER : config/plateforme.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Centralise toutes les constantes de configuration métier
 * de la plateforme. Au lieu de disperser les paramètres dans
 * le code (magic numbers), on les regroupe ici pour qu'ils
 * soient facilement modifiables sans toucher au code.
 *
 * POURQUOI CETTE APPROCHE :
 * - Permet de modifier les paramètres métier sans redéployer
 *   du code (en les stockant en BDD via PlatformeReglage)
 * - Fournit des valeurs par défaut saines
 * - Documente toutes les règles métier au même endroit
 *
 * USAGE : config('plateforme.commission_taux_defaut')
 * ============================================================
 */

return [

    /*
    |--------------------------------------------------------------------------
    | INFORMATIONS GÉNÉRALES
    |--------------------------------------------------------------------------
    */
    'nom'     => env('PLATEFORME_NOM', 'ServicePro'),
    'version' => '1.0.0',
    'devise'  => env('PLATEFORME_DEVISE', 'EUR'),
    'symbole_devise' => env('PLATEFORME_SYMBOLE_DEVISE', '€'),
    'locale'  => 'fr',
    'fuseau_horaire' => env('PLATEFORME_TIMEZONE', 'Europe/Paris'),

    /*
    |--------------------------------------------------------------------------
    | MODÈLE ÉCONOMIQUE — COMMISSIONS
    |--------------------------------------------------------------------------
    | commission_taux_defaut : Taux de commission prélevé sur chaque transaction
    | commission_taux_min    : Taux minimum applicable
    | commission_taux_max    : Taux maximum applicable (plafond)
    |
    | IMPORTANT : Ces valeurs sont en POURCENTAGE (10 = 10%)
    | Elles peuvent être surchargées par catégorie ou par prestataire
    |--------------------------------------------------------------------------
    */
    'commission' => [
        'taux_defaut'   => env('COMMISSION_TAUX_DEFAUT', 15),   // 15%
        'taux_min'      => env('COMMISSION_TAUX_MIN', 5),        // 5%
        'taux_max'      => env('COMMISSION_TAUX_MAX', 30),       // 30%
        'frais_retrait' => env('COMMISSION_FRAIS_RETRAIT', 1.5), // 1.5%
    ],

    /*
    |--------------------------------------------------------------------------
    | ABONNEMENTS FREEMIUM (Modèle Économique)
    |--------------------------------------------------------------------------
    | La plateforme propose deux niveaux pour les prestataires :
    | - Gratuit (freemium) : accès limité, commission plus élevée
    | - Premium : accès complet, commission réduite
    |--------------------------------------------------------------------------
    */
    'abonnement' => [
        'gratuit' => [
            'nom'                  => 'Gratuit',
            'prix_mensuel'         => 0,
            'commission_taux'      => 20,        // Commission plus haute = 20%
            'services_max'         => 3,          // Max 3 services publiés
            'photos_portfolio_max' => 5,
            'mise_en_avant'        => false,
        ],
        'premium' => [
            'nom'                  => 'Premium',
            'prix_mensuel'         => 29.99,      // 29.99€ / mois
            'commission_taux'      => 10,         // Commission réduite = 10%
            'services_max'         => null,       // Illimité
            'photos_portfolio_max' => 50,
            'mise_en_avant'        => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | RÉSERVATIONS — RÈGLES MÉTIER
    |--------------------------------------------------------------------------
    */
    'reservation' => [
        // Délai minimum avant réservation (en heures)
        'delai_minimum_heures'         => 2,

        // Durée maximale d'une réservation (en heures)
        'duree_max_heures'             => 24,

        // Délai d'annulation sans frais (en heures avant le service)
        'annulation_gratuite_heures'   => 24,

        // Pourcentage de remboursement si annulation tardive (< 24h)
        'annulation_tardive_remboursement_pourcent' => 50,

        // Délai pour valider un service terminé (en heures)
        // Passé ce délai, le paiement est libéré automatiquement
        'validation_auto_heures'       => 48,

        // Délai pendant lequel un prestataire peut accepter/refuser (en heures)
        'delai_reponse_prestataire_heures' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | PAIEMENTS & ESCROW
    |--------------------------------------------------------------------------
    */
    'paiement' => [
        'passerelle_defaut' => env('PAIEMENT_PASSERELLE', 'stripe'),
        'montant_min'       => 5.00,    // Montant minimum d'une transaction (€)
        'montant_max'       => 10000.00, // Montant maximum
        'retrait_min'       => 20.00,   // Montant minimum de retrait

        'stripe' => [
            'cle_publique'  => env('STRIPE_KEY'),
            'cle_secrete'   => env('STRIPE_SECRET'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC (VÉRIFICATION D'IDENTITÉ)
    |--------------------------------------------------------------------------
    | Documents obligatoires pour les prestataires avant validation
    |--------------------------------------------------------------------------
    */
    'kyc' => [
        'documents_obligatoires' => [
            'carte_identite',   // Pièce d'identité
            'kbis_ou_siret',    // KBIS ou attestation SIRET
        ],
        'documents_optionnels' => [
            'assurance',        // Assurance professionnelle
            'diplome',          // Diplômes/certifications
        ],
        // Délai de validation admin (en jours ouvrés)
        'delai_validation_jours' => 3,
    ],

    /*
    |--------------------------------------------------------------------------
    | PARRAINAGE
    |--------------------------------------------------------------------------
    */
    'parrainage' => [
        'actif'                  => true,
        'bonus_parrain'          => 10.00,   // Bonus pour le parrain (€)
        'bonus_filleul'          => 5.00,    // Bonus pour le filleul (€)
        // Condition : le filleul doit effectuer sa première réservation
        'condition_premiere_resa' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | SÉCURITÉ
    |--------------------------------------------------------------------------
    */
    'securite' => [
        // Nombre de tentatives de connexion avant blocage
        'max_tentatives_connexion'   => 5,
        // Durée du blocage (en minutes)
        'duree_blocage_minutes'      => 15,
        // Durée de validité d'un token JWT (en minutes)
        'jwt_duree_minutes'          => 60,
        // Durée token de refresh (en jours)
        'jwt_refresh_jours'          => 30,
        // Durée de validité d'un lien d'activation email (en heures)
        'activation_email_heures'    => 24,
        // Durée de validité d'un lien de réinitialisation (en minutes)
        'reset_mdp_minutes'          => 60,
        // Durée de validité d'un code OTP SMS (en minutes)
        'otp_sms_minutes'            => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'defaut'         => 15,
        'max'            => 100,
        'prestataires'   => 20,
        'reservations'   => 10,
        'messages'       => 30,
        'avis'           => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | UPLOAD DE FICHIERS
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'taille_max_mo'          => 10,       // 10 Mo max
        'types_images'           => ['jpeg', 'png', 'webp', 'gif'],
        'types_documents'        => ['pdf', 'jpg', 'jpeg', 'png'],
        'types_videos'           => ['mp4', 'mov', 'avi'],
        'portfolio_photos_max'   => 20,       // Max photos portfolio (gratuit)
        'disque'                 => env('FILESYSTEM_DISK', 'public'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AVIS & NOTATION
    |--------------------------------------------------------------------------
    */
    'avis' => [
        'note_min'           => 1,
        'note_max'           => 5,
        // Délai pour laisser un avis après service (en jours)
        'delai_avis_jours'   => 14,
        // Délai pour répondre à un avis (en jours)
        'delai_reponse_jours' => 30,
        'modertion_auto'     => false,   // Pas de modération IA pour l'instant
    ],

    /*
    |--------------------------------------------------------------------------
    | GÉOLOCALISATION
    |--------------------------------------------------------------------------
    */
    'geolocalisation' => [
        'rayon_recherche_defaut_km' => 50,
        'rayon_max_km'              => 200,
        'google_maps_key'           => env('GOOGLE_MAPS_API_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */
    'notification' => [
        'firebase_server_key'     => env('FIREBASE_SERVER_KEY'),
        'canaux_actifs'           => ['mail', 'database', 'push'],
    ],

];
