@extends('layouts.provider')
@section('title', 'Provider dashboard')
@section('content')
<section class="provider-welcome">
    <div><span class="eyebrow">YOUR NEXT OPPORTUNITY</span><h1>Welcome, {{ explode(' ', auth()->user()->name)[0] }}.</h1><p>A little skill. A big difference. Find the work that fits you.</p></div>
    <a class="button button-primary" href="{{ route('provider.tasks.index') }}">Find tasks <span aria-hidden="true">↗</span></a>
</section>
<section class="provider-stats" aria-label="Dashboard statistics">
    @foreach($stats as $label => $value)<article class="provider-stat"><span>{{ $label }}</span><strong>{{ number_format($value) }}</strong></article>@endforeach
</section>
<section class="provider-profile-callout">
    <div><span class="eyebrow">YOUR PROFESSIONAL PROFILE</span><h2>{{ $profile ? $profile->headline : 'Let your experience speak.' }}</h2><p>{{ $profile ? $profile->service_area.' · '.$profile->years_experience.' years of experience' : 'Add your skills, experience and service area to build your professional profile.' }}</p></div>
    <a class="button button-outline" href="{{ route('provider.profile.edit') }}">{{ $profile ? 'Update profile' : 'Create profile' }}</a>
</section>
<section aria-labelledby="latest-tasks"><div class="provider-section-heading"><h2 id="latest-tasks">Fresh opportunities</h2><a href="{{ route('provider.tasks.index') }}">View all tasks →</a></div>
    <div class="provider-task-grid">@forelse($tasks as $task) @include('features.provider.task-card') @empty <div class="provider-empty"><h3>Good work starts here.</h3><p>No tasks are available right now. Check back for new customer requests.</p></div> @endforelse</div>
</section>
<section aria-labelledby="recent-bids"><div class="provider-section-heading"><h2 id="recent-bids">Recent bid activity</h2><a href="{{ route('provider.bids.index') }}">View my bids →</a></div>
    @forelse($recentBids as $bid)<article class="provider-bid-row"><a href="{{ route('provider.tasks.show', $bid->post_id) }}">{{ $bid->post?->title ?? 'Task unavailable' }}</a><span>{{ $bid->selection_label }}</span><strong>BDT {{ number_format($bid->amount, 2) }}</strong></article>
    @empty <div class="provider-empty"><p>You have no recorded bids yet. Your bid history will appear here.</p></div>@endforelse
</section>
<section aria-labelledby="recent-messages"><div class="provider-section-heading"><h2 id="recent-messages">Unread task messages</h2><a href="{{ route('notifications.index') }}">View all notifications &rarr;</a></div>
    @forelse($recentMessages as $notification)<article class="provider-bid-row"><div><strong>{{ $notification->data['message'] ?? 'New task message' }}</strong><p>{{ $notification->data['task_title'] ?? 'Task conversation' }} &middot; {{ $notification->created_at->diffForHumans() }}</p></div><a href="{{ $notification->data['url'] ?? route('notifications.index') }}">Open conversation</a></article>
    @empty <div class="provider-empty"><p>You have no unread task messages.</p></div>@endforelse
</section>
@endsection
