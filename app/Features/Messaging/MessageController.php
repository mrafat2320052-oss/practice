<?php

namespace App\Features\Messaging;

use App\Models\Conversation;
use App\Notifications\TaskEventNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController
{
    public function store(Request $request, int $conversation, ConversationController $conversations): RedirectResponse
    {
        $user = $request->user();
        abort_unless(in_array($user->account_type, ['customer', 'provider'], true), 403);
        $record = Conversation::with('assignment.post')->findOrFail($conversation);
        $conversations->authorizeParticipant($record->assignment, $user->id);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:4000', 'regex:/\S/u'],
        ]);

        $message = $record->messages()->create([
            'sender_id' => $user->id,
            'body' => trim($validated['body']),
        ]);
        $assignment = $record->assignment()->with(['post.customer', 'provider'])->firstOrFail();
        $recipient = $assignment->provider_id === $user->id
            ? $assignment->post->customer
            : $assignment->provider;
        $recipient->notify(new TaskEventNotification(
            'message_received', 'New message from '.$user->name, $assignment->post->title,
            route('messages.show', $assignment->id), 'message:'.$message->id.':received'
        ));

        return redirect()->route('messages.show', $assignment->id)->with('status', 'Message sent.');
    }
}
