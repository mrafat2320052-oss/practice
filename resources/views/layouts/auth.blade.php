{{-- Feature: Shared authentication layout. Render the active feature's assets, form and welcome copy. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in or create your MiniMates account.">
    <title>@yield('title') | MiniMates</title>
    <link rel="stylesheet" href="{{ mmAsset('assets/css/shared/auth.css') }}">
    <script src="{{ mmAsset('assets/js/shared/auth.js') }}" defer></script>
    @include('components.assets', ['feature' => $feature])
</head>
<body class="mm-auth-page">
    <header class="mm-auth-header">
        <a class="mm-brand" href="{{ route('home') }}">
<span class="mm-auth-mark"><?= mmIcon('home') ?>
</span>
<span>Mini<span>Mates</span>
</span>
</a>
        <a class="mm-home-link" href="{{ route('home') }}">Back to homepage</a>
    </header>
    <main class="mm-auth-main">
        @include('components.form-errors')
        <div class="mm-auth-card @yield('card-class')" data-auth-card>
            @yield('form')
            <aside class="mm-welcome-panel" aria-label="Welcome to MiniMates">
                @yield('welcome')
            </aside>
        </div>
        <p class="mm-auth-footer">Everyday services. A little closer to home.</p>
    </main>
</body>
</html>
