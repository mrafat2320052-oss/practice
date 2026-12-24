<!DOCTYPE html>
@php($providerUnreadNotificationCount = auth()->user()->unreadNotifications()->count())
@php($providerUnreadMessageCount = auth()->user()->unreadNotifications()->where('data->event', 'message_received')->count())
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find customer tasks and manage your MiniMates professional profile.">
    <title>@yield('title') | MiniMates</title>
    @include('components.assets', ['feature' => $feature ?? 'provider'])
</head>
<body class="customer-page provider-page">
<a class="skip-link" href="#main">Skip to content</a>
<div class="customer-shell">
    <aside class="customer-sidebar" aria-label="Provider workspace">
        <div class="sidebar-brand">{!! mmBrand() !!}</div>
        <button class="menu-toggle workspace-menu-toggle" type="button" aria-expanded="false" aria-controls="workspace-menu" data-menu-toggle>Menu</button>
        <span class="sidebar-label">PROVIDER WORKSPACE</span>
        <nav class="sidebar-nav" id="workspace-menu" aria-label="Provider navigation">
            @foreach(['dashboard' => ['provider.dashboard', 'Overview'], 'tasks' => ['provider.tasks.index', 'Find tasks'], 'bids' => ['provider.bids.index', 'My bids'], 'messages' => ['messages.index', 'Messages'], 'notifications' => ['notifications.index', 'Notifications'], 'profile' => ['provider.profile.edit', 'Professional profile']] as $key => [$routeName, $label])
                <a class="sidebar-link {{ $activePage === $key ? 'is-active' : '' }}" href="{{ route($routeName) }}" @if($activePage === $key) aria-current="page" @endif>{{ $label }}@if($key === 'messages' && $providerUnreadMessageCount > 0) <span class="notifications-header-badge">{{ $providerUnreadMessageCount }}</span>@elseif($key === 'notifications' && $providerUnreadNotificationCount > 0) <span class="notifications-header-badge">{{ $providerUnreadNotificationCount }}</span>@endif</a>
            @endforeach
            <a class="sidebar-link" href="{{ route('home') }}">Back to home</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="sidebar-link sidebar-logout" type="submit">Log out</button></form>
        </nav>
        <div class="sidebar-help"><strong>Make your skills<br>your next opportunity.</strong><p>Keep your profile current and discover work in your area.</p><a class="button button-outline button-small" href="{{ route('provider.profile.edit') }}">Edit profile</a></div>
    </aside>
    <main class="customer-main" id="main">
        @include('components.header')
        <div class="customer-content provider-content">
            @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
            @include('components.form-errors')
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
