@extends(auth()->user()->account_type === 'provider' ? 'layouts.provider' : 'layouts.customer')

@section('title', 'Notifications')

@section('content')
<section class="notifications-page" aria-labelledby="notifications-heading">
    <div class="notifications-heading">
        <div><p class="notifications-eyebrow">YOUR UPDATES</p><h1 id="notifications-heading">Notifications</h1></div>
        <span class="notifications-count">{{ $unreadCount }} unread</span>
    </div>
    @if($notifications->isEmpty())
        <div class="notifications-empty"><h2>You’re all caught up</h2><p>Task and proposal updates will appear here.</p></div>
    @else
        <div class="notifications-list">
            @foreach($notifications as $notification)
                <article class="notification-card {{ $notification->read_at ? 'is-read' : 'is-unread' }}">
                    <div class="notification-copy"><p>{{ $notification->data['message'] ?? 'You have a task update.' }}</p><strong>{{ $notification->data['task_title'] ?? 'Task update' }}</strong><time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time></div>
                    <div class="notification-actions">
                        <a href="{{ $notification->data['url'] ?? route('notifications.index') }}">View update</a>
                        @unless($notification->read_at)
                            <form method="post" action="{{ route('notifications.read', $notification->id) }}">@csrf @method('PATCH')<button type="submit">Mark as read</button></form>
                        @else <span class="notification-read-label">Read</span> @endunless
                    </div>
                </article>
            @endforeach
        </div>
        {{ $notifications->links() }}
    @endif
</section>
@endsection
