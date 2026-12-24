<?php

namespace App\Features\Auth;

use App\Models\User;

class AccountDestination
{
    public static function url(User $user): string
    {
        return self::allowedUrls($user)[0];
    }

    public static function allowedUrls(User $user): array
    {
        $routes = match ($user->account_type) {
            'customer' => ['dashboard', 'profile.edit', 'bidding-posts.index'],
            'provider' => ['provider.dashboard', 'provider.profile.edit', 'provider.tasks.index', 'provider.bids.index'],
            'admin' => ['admin.dashboard'],
            default => abort(403, 'You are not authorized to access this page.'),
        };

        return array_map(fn (string $name) => route($name), $routes);
    }
}
