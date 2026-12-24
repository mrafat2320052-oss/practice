@extends('layouts.customer')
@section('title', 'Accepted selection')
@section('body-class', 'proposal-workspace')
@section('content')
<div class="customer-content provider-content selection-content">
    @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
    <section class="provider-welcome"><div><span class="eyebrow">PROVIDER SELECTED</span><h1>{{ $task->title }}</h1><p>Bidding is closed for this task.</p></div><span class="proposal-status">{{ ucfirst($task->selection->status) }}</span></section>
    <article class="provider-panel"><h2>Accepted bid</h2><dl class="proposal-facts"><div><dt>Selected provider</dt><dd>{{ $task->selection->provider->name }}</dd></div><div><dt>Accepted amount</dt><dd>BDT {{ number_format($task->selection->acceptedBid->amount, 2) }}</dd></div><div><dt>Selection timestamp</dt><dd>{{ $task->selection->selected_at->format('d M Y, g:i a') }} (Bangladesh)</dd></div></dl><h3>Original proposal</h3><p class="provider-description">{{ $task->selection->acceptedBid->message }}</p><p>Task progress and work completion will be managed in the upcoming assignment workflow.</p></article>
    <div class="proposal-actions"><a class="button button-outline" href="{{ route('bidding-posts.index') }}">Back to My Tasks</a><a class="button button-outline" href="{{ route('bidding-posts.show', $task->id) }}">View Task</a><a class="button button-primary" href="#selected-provider">View Selected Provider</a><a class="button button-outline" href="{{ route('messages.show', $task->selection->id) }}">Message provider</a></div>
    @include('features.bid-acceptance.provider', ['provider' => $task->selection->provider])
</div>
@endsection
