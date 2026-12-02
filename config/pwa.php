<?php

return [

    // Display the PWA installation button.
    'install-button' => true,

    // PWA manifest configuration.
    'manifest' => [

        // Application name.
        'name' => 'UCC IT Portal',

        // Short application name.
        'short_name' => 'IT Portal',

        // Background colour.
        'background_color' => '#08083B',

        // Open as a standalone application.
        'display' => 'standalone',

        // Application description.
        'description' => 'UCC Department of Information Technology Portal.',

        // Application theme colour.
        'theme_color' => '#08083B',

        // Application icons stored in public/images.
        'icons' => [
            [
                'src' => 'images/it-portal-pwa-192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => 'images/it-portal-pwa-512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
        ],
    ],

    // Enable debugging based on the environment settings.
    'debug' => env('APP_DEBUG', false),

    // Livewire integration is not required.
    'livewire-app' => false,

];