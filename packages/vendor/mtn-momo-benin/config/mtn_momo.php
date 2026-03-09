<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MTN MOMO API User
    |--------------------------------------------------------------------------
    | L'identifiant de l'utilisateur API (X-Reference-Id) fourni par MTN.
    */
    'api_user' => env('MTN_MOMO_API_USER', ''),

    /*
    |--------------------------------------------------------------------------
    | MTN MOMO API Key
    |--------------------------------------------------------------------------
    | La clé API associée à l'utilisateur API MTN.
    */
    'api_key' => env('MTN_MOMO_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Clés de souscription (Ocp-Apim-Subscription-Key)
    |--------------------------------------------------------------------------
    | Clé primaire et secondaire utilisées en alternance aléatoire.
    */
    'subscription_keys' => [
        env('MTN_MOMO_PRIMARY_KEY', ''),
        env('MTN_MOMO_SECONDARY_KEY', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Environnement
    |--------------------------------------------------------------------------
    | Valeurs possibles : sandbox | production
    */
    'environment' => env('MTN_MOMO_ENV', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Devise
    |--------------------------------------------------------------------------
    | Devise utilisée pour les transactions (XOF = Franc CFA).
    */
    'currency' => env('MTN_MOMO_CURRENCY', 'XOF'),

    /*
    |--------------------------------------------------------------------------
    | URL de Callback
    |--------------------------------------------------------------------------
    | URL appelée par MTN après traitement d'un paiement (webhook).
    */
    'callback_url' => env('MTN_MOMO_CALLBACK_URL', ''),

    /*
    |--------------------------------------------------------------------------
    | Durée de cache du token (minutes)
    |--------------------------------------------------------------------------
    | Le Bearer token est mis en cache pendant ce nombre de minutes.
    */
    'token_cache_minutes' => 50,

    /*
    |--------------------------------------------------------------------------
    | Préfixe du dashboard
    |--------------------------------------------------------------------------
    | Préfixe URL pour les routes du dashboard admin.
    */
    'dashboard_prefix' => 'mtn-admin',

    /*
    |--------------------------------------------------------------------------
    | Middleware du dashboard
    |--------------------------------------------------------------------------
    | Middleware appliqués aux routes du dashboard admin.
    */
    'dashboard_middleware' => ['web', 'auth'],

    /*
    |--------------------------------------------------------------------------
    | Délai avant vérification des transactions PENDING (minutes)
    |--------------------------------------------------------------------------
    | Nombre de minutes après lesquelles une transaction PENDING sera
    | re-vérifiée par la commande mtn-momo:check-pending.
    */
    'pending_check_delay_minutes' => 2,

    /*
    |--------------------------------------------------------------------------
    | Durée de validité d'un lien de paiement en jours.
    */
    'link_expiry_days' => 7,
];
