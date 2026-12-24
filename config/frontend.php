<?php

/*
 * Feature: Feature assets.
 * Declares assets for currently integrated features.
 */

return [
    'features' => [
        'home' => ['script' => true],
        'catalog' => ['script' => true],
        'dashboard' => ['script' => true, 'style_dependencies' => ['catalog']],
        'booking' => ['script' => true],
        'profile' => ['script' => false],
        'bidding-posts' => ['script' => false],
        'provider' => ['script' => false],
        'provider-bidding' => ['script' => true, 'style_dependencies' => ['provider']],
        'bid-acceptance' => ['script' => true, 'style_dependencies' => ['provider', 'provider-bidding']],
        'registration' => ['script' => true],
        'login' => ['script' => true],
        'notifications' => ['script' => false],
        'messaging' => ['script' => true, 'style_file' => 'messages', 'script_file' => 'messages'],
    ],
];
