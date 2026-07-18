<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WebAuthn Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for WebAuthn/Passkey authentication
    |
    */

    'id' => env('WEBAUTHN_ID', env('APP_URL', 'localhost')),
    'name' => env('WEBAUTHN_NAME', config('app.name', 'Style Masr Admin')),

    'credentials' => [
        'timeout' => env('WEBAUTHN_TIMEOUT', 60000),
    ],

    'authenticator_selection' => [
        'authenticator_attachment' => 'platform',
        'require_resident_key' => true,
        'user_verification' => 'preferred',
    ],

    'attestation' => 'none',
];
