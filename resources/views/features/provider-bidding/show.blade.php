@extends('layouts.provider', ['feature' => 'provider-bidding'])
@section('title', 'Proposal details')
@section('content')
<a class="provider-back" href="{{ route('provider.bids.index') }}">&larr; Back to My Bids</a>
<section class="provider-welcome"><div><span class="eyebrow">PROPOSAL #{{ $bid->id }}</span><h1>Your proposal.</h1><p>{{ $bid->post?->title ?? 'Task unavailable' }}</p></div><span class="proposal-status proposal-status-{{ $bid->status }}">{{ $bid->selection_label }}</span></section>
<div class="proposal-layout">
            @if($bid->selection_label === 'Accepted')<div class="notice" role="status">Your bid was accepted. Selected {{ $bid->post->selection->selected_at->format('d M Y, g:i a') }} (Bangladesh). <a href="{{ route('messages.show', $bid->post->selection->id) }}">Message the customer</a></div>@endif
    <article class="provider-panel">
        <h2>{{ $bid->post?->title ?? 'Task unavailable' }}</h2>
        <dl class="proposal-facts">
            @if($bid->post)<div><dt>Customer budget</dt><dd>BDT {{ number_format($bid->post->budget_min, 2) }} &ndash; {{ number_format($bid->post->budget_max, 2) }}</dd></div><div><dt>Service location</dt><dd>{{ $bid->post->location }}</dd></div><div><dt>Preferred service date</dt><dd>{{ $bid->post->preferred_date->format('d M Y') }}</dd></div><div><dt>Bidding deadline</dt><dd>{{ $bid->post->bidding_deadline->format('d M Y, g:i a') }} (Bangladesh)</dd></div>@endif
            <div><dt>Submitted</dt><dd>{{ $bid->created_at->format('d M Y, g:i a') }} (Bangladesh)</dd></div>
            <div><dt>Last updated</dt><dd>{{ ($bid->updated_at ?? $bid->created_at)->format('d M Y, g:i a') }} (Bangladesh)</dd></div>
        </dl>
        @if($bid->post)<a class="button button-outline" href="{{ route('provider.tasks.show', $bid->post_id) }}">View Task</a>@endif
    </article>
    <article class="provider-panel proposal-detail">
        <span class="eyebrow">YOUR BID AMOUNT</span><strong class="proposal-price">BDT {{ number_format($bid->amount, 2) }}</strong>
        @if($bid->post && ($bid->amount < $bid->post->budget_min || $bid->amount > $bid->post->budget_max))<p class="proposal-budget-feedback is-outside">Your bid is outside the customer's budget range.</p>@endif
        <h2>Proposal message</h2><p class="provider-description">{{ $bid->message }}</p>
        @include('features.provider-bidding.withdraw')
        @if(!$bid->canWithdraw())<p class="proposal-help">{{ $bid->status === 'withdrawn' ? 'This proposal has been withdrawn. Its history is retained, and it cannot be resubmitted.' : 'Withdrawal is unavailable because this task is no longer open for proposals.' }}</p>@endif
    </article>
</div>
@endsection
