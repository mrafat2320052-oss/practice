<?php

/*
 * Feature: Bidding posts / State changes.
 * How it works: Locks the owned request in a transaction before create, edit, close, cancel or conditional reopen.
 */

namespace App\Features\BiddingPosts;

use App\Features\Notifications\TaskNotificationService;
use App\Models\BiddingPost;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Bidding posts: one transaction for create, edit, close, cancel, and safe reopening. */
class ManageBiddingPost
{
    public function __construct(private readonly TaskNotificationService $notifications) {}

    public function handle(User $customer, array $data): BiddingPost
    {
        $post = DB::transaction(function () use ($customer, $data) {
            // Step 1: scope by the signed-in customer and lock existing requests before changing state.
            $post = ! empty($data['post_id'])
                ? $customer->biddingPosts()->lockForUpdate()->findOrFail($data['post_id'])
                : new BiddingPost;

            if ($post->exists && $post->selection()->exists()) {
                throw ValidationException::withMessages(['post_id' => 'A provider has been selected. This task can no longer be edited, reopened or cancelled here.']);
            }
            // Step 2: enforce the state transition again inside the lock; never trust hidden form fields.
            if ($data['action'] === 'reopen') {
                if (! $post->canReopen()) {
                    throw ValidationException::withMessages(['post_id' => 'Only unexpired closed or cancelled posts without offers can be reopened.']);
                }
                $post->status = 'open';
            } elseif ($data['action'] !== 'save') {
                if ($post->status !== 'open') {
                    throw ValidationException::withMessages(['post_id' => 'This post is already closed.']);
                }
                $post->status = $data['action'];
            } else {
                if ($post->exists && ! $post->canEdit()) {
                    throw ValidationException::withMessages(['post_id' => 'Only open, unexpired posts without offers can be edited.']);
                }
                $post->fill(collect($data)->except(['action', 'post_id'])->all());
                if ($post->bidding_deadline->isPast()) {
                    throw ValidationException::withMessages(['bidding_deadline' => 'The bidding deadline has passed.']);
                }
                if (! $post->exists) {
                    $post->customer_id = $customer->id;
                    $post->status = 'open';
                }
            }

            // Step 3: commit the request only. A status change never creates a booking or erases history.
            $post->save();

            return $post;
        });

        if ($post->wasRecentlyCreated) {
            $this->notifications->newTaskAvailable($post);
        }

        return $post;
    }
}
