@extends(auth()->user()->account_type === 'provider' ? 'layouts.provider' : 'layouts.customer')

@section('title', 'Task messages')

@section('content')
<section class="messages-page" aria-labelledby="messages-heading">
    <header class="messages-heading"><div><p class="messages-eyebrow">ASSIGNED TASKS</p><h1 id="messages-heading">Task messages</h1><p>Conversations with the customer or provider assigned to each task.</p></div></header>
    @if($assignments->isEmpty())
        <div class="messages-empty"><h2>No assigned tasks yet</h2><p>Messages become available after a provider is selected for a task.</p></div>
    @else
        <div class="conversation-list">
            @foreach($assignments as $assignment)
                <a class="conversation-link" href="{{ route('messages.show', $assignment->id) }}">
                    <span class="conversation-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->account_type === 'provider' ? $assignment->post->customer->name : $assignment->provider->name, 0, 1)) }}</span>
                    <span class="conversation-summary"><strong>{{ $assignment->post->title }}</strong><span>{{ auth()->user()->account_type === 'provider' ? $assignment->post->customer->name : $assignment->provider->name }}</span></span>
                    <span class="conversation-date">Selected {{ $assignment->selected_at->format('d M Y') }}</span>
                    <span class="conversation-arrow" aria-hidden="true">&rarr;</span>
                </a>
            @endforeach
        </div>
        {{ $assignments->links() }}
    @endif
</section>
@endsection
