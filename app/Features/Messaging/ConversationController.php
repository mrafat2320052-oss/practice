<?php

namespace App\Features\Messaging;

use App\Models\Conversation;
use App\Models\TaskAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ConversationController
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(in_array($user->account_type, ['customer', 'provider'], true), 403);

        $assignments = TaskAssignment::query()->with(['post', 'provider'])
            ->when($user->account_type === 'provider',
                fn ($query) => $query->where('provider_id', $user->id),
                fn ($query) => $query->whereHas('post', fn ($post) => $post->where('customer_id', $user->id)))
            ->latest('selected_at')->paginate(15);

        return view('features.messaging.index', [
            'assignments' => $assignments,
            'feature' => 'messaging',
            'activePage' => 'messages',
            'pageLabel' => 'Task messages',
        ]);
    }

    public function show(Request $request, int $assignment): View
    {
        $user = $request->user();
        abort_unless(in_array($user->account_type, ['customer', 'provider'], true), 403);
        $taskAssignment = TaskAssignment::with(['post.customer', 'provider'])->findOrFail($assignment);
        $this->authorizeParticipant($taskAssignment, $user->id);
        $user->unreadNotifications()->where('data->event', 'message_received')
            ->where('data->url', route('messages.show', $taskAssignment->id))
            ->update(['read_at' => now()]);

        $conversation = Conversation::firstOrCreate(['assignment_id' => $taskAssignment->id]);
        $messages = $conversation->messages()->with('sender:id,name')->orderBy('created_at')->orderBy('id')->paginate(30);

        return view('features.messaging.show', [
            'conversation' => $conversation,
            'assignment' => $taskAssignment,
            'messages' => $messages,
            'feature' => 'messaging',
            'activePage' => 'messages',
            'pageLabel' => 'Task conversation',
        ]);
    }

    public function authorizeParticipant(TaskAssignment $assignment, int $userId): void
    {
        abort_unless($assignment->provider_id === $userId || $assignment->post?->customer_id === $userId, 403);
    }
}
