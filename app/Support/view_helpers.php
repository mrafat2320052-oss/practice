<?php

/*
 * Feature: Shared view helpers.
 * How it works: Escapes output, versions asset URLs and renders shared branding, icons and service cards.
 */
/** Shared views: serve local assets with a file timestamp so renamed styles refresh correctly. */
function mmAsset(string $path): string
{
    $path = preg_replace('#^(\.\./)+#', '', $path);
    $file = public_path($path);

    return mmEscape(asset($path).'?v='.(is_file($file) ? filemtime($file) : '1'));
}
/** Shared views: escape untrusted text before rendering it in legacy PHP template fragments. */
function mmEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function mmIcon(string $name): string
{
    $paths = [
        'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6.5"/>
<path d="m16 16 5 5"/>',
        'cleaning' => '<path d="m12 3 2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4Z"/>',
        'plumbing' => '<path d="M14 4a6 6 0 0 0-7 7L3 15a3 3 0 0 0 4 4l4-4a6 6 0 0 0 7-7l-4 4-4-4Z"/>',
        'electrical' => '<path d="m13 2-9 12h7l-1 8 10-12h-7Z"/>',
        'ac-repair' => '<path d="M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M8 4l4 3 4-3M8 20l4-3 4 3"/>',
        'moving' => '<path d="M3 7h11v11H3zM14 11h4l3 4v3h-7M3 3h8"/>
<circle cx="7" cy="19" r="2"/>
<circle cx="17" cy="19" r="2"/>',
        'beauty' => '<path d="M12 20s-8-4-8-10a4 4 0 0 1 8-2 4 4 0 0 1 8 2c0 6-8 10-8 10Z"/>',
        'car-wash' => '<path d="m5 11 2-5h10l2 5M4 11h16v7H4zM6 18v2m12-2v2M7 14h1m8 0h1M3 3v3m18-3v3"/>',
        'car-repair' => '<path d="m4 13 2-5h8M3 13h13v6H3zM5 19v2m9-2v2M6 16h1m4 0h1M18 3a3 3 0 0 0 1 5l-4 4 2 2 4-4a3 3 0 0 0 1-5l-2 2-2-2Z"/>',
        'car-painting' => '<path d="m4 13 2-5h8M3 13h13v6H3zM5 19v2m9-2v2M6 16h1m4 0h1M17 3h5v5h-5zM19 8v4m-3-7h-2m0 3-2 1m2-7-2-1"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/>
<rect x="14" y="3" width="7" height="7" rx="1"/>
<rect x="3" y="14" width="7" height="7" rx="1"/>
<rect x="14" y="14" width="7" height="7" rx="1"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/>
<path d="M7 3v4M17 3v4M3 11h18M7 15h3M14 15h3"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>
<circle cx="12" cy="12" r="10"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/>
<path d="M12 7v5l3 2"/>',
        'close' => '<path d="m6 6 12 12M6 18 18 6"/>',
        'logout' => '<path d="M9 4H4v16h5M9 12h12m-4-4 4 4-4 4"/>',
        'user' => '<circle cx="12" cy="8" r="4"/>
<path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
    ];

    return '<svg class="ui-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name] ?? $paths['home']).'</svg>';
}

function mmBrand(): string
{
    $href = route('home');

    return '<a class="brand" href="'.mmEscape($href).'" aria-label="MiniMates home">
<span class="brand-mark">'.mmIcon('home').'</span>
<span>Mini<span class="brand-accent">Mates</span>
</span>
</a>';
}

function mmServiceCard(array $service): void
{
    echo view('components.service-card', compact('service'))->render();
}
