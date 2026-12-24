@extends(auth()->user()->account_type === 'provider' ? 'layouts.provider' : 'layouts.customer')

@section('title', 'Task conversation')

@section('content')
<section class="messages-page conversation-page" aria-labelledby="conversation-heading">
    <a class="messages-back" href="{{ route('messages.index') }}">&larr; All task messages</a>
    <header class="conversation-header">
        <div><p class="messages-eyebrow">TASK CONVERSATION</p><h1 id="conversation-heading">{{ $assignment->post->title }}</h1><p>With {{ auth()->id() === $assignment->provider_id ? $assignment->post->customer->name : $assignment->provider->name }}</p></div>
        <span class="conversation-task-date">Selected {{ $assignment->selected_at->format('d M Y') }}</span>
    </header>
    @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
    <div class="message-thread" aria-label="Conversation messages">
        @forelse($messages as $message)
            <article class="message-bubble {{ $message->sender_id === auth()->id() ? 'message-mine' : 'message-theirs' }}">
                <p class="message-sender">{{ $message->sender->name }}</p>
                <p class="message-body">{{ $message->body }}</p>
                <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d M Y, g:i a') }} (Bangladesh)</time>
            </article>
        @empty
            <div class="message-empty"><p>No messages yet. Start the conversation with a task-related update.</p></div>
        @endforelse
    </div>
    {{ $messages->links() }}
    <form class="message-composer" method="post" action="{{ route('messages.store', $conversation->id) }}" data-message-form>
        @csrf
        <label for="message-body">Write a message</label>
        <textarea id="message-body" name="body" rows="3" maxlength="4000" required placeholder="Share an update about this task...">{{ old('body') }}</textarea>
        @error('body')<p class="message-error" role="alert">{{ $message }}</p>@enderror
        <div class="composer-footer"><span>Up to 4,000 characters</span><button class="button button-primary" type="submit">Send message</button></div>
    </form>
</section>
@endsection
