<?php

namespace App\Features\BidAcceptance;

use App\Models\BiddingPost;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Notifications\TaskEventNotification;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BidAcceptanceService
{
    public function accept(User $customer, int $postId, int $bidId): TaskAssignment
    {
        abort_unless($customer->account_type === 'customer', 403);
        try {
            $selection = DB::transaction(function () use ($customer, $postId, $bidId) {
                // Match F3 submit/withdraw and customer CRUD: post first, then bid.
                $post = BiddingPost::where('customer_id', $customer->id)->lockForUpdate()->findOrFail($postId);
                abort_unless($post->customer?->account_type === 'customer', 403);
                if (! $post->canSelectBid()) {
                    throw ValidationException::withMessages(['bid' => 'This task cannot select a provider: it is closed, already selected, or its service date has passed.']);
                }
                $bid = $post->bids()->lockForUpdate()->findOrFail($bidId);
                $provider = User::whereKey($bid->provider_id)->lockForUpdate()->first();
                if ($bid->status !== 'submitted' || $provider?->account_type !== 'provider' || (float) $bid->amount <= 0) {
                    throw ValidationException::withMessages(['bid' => 'This proposal or provider is no longer eligible for selection.']);
                }
                $selection = TaskAssignment::create([
                    'post_id' => $post->id, 'accepted_bid_id' => $bid->id,
                    'provider_id' => $provider->id, 'selected_at' => now(), 'status' => 'selected',
                ]);
                $post->status = 'closed';
                $post->save();

                return $selection;
            }, 3);

            $selection->load('post', 'provider');
            $selection->provider->notify(new TaskEventNotification(
                'bid_accepted', 'Your proposal was selected', $selection->post->title,
                route('provider.bids.show', $selection->accepted_bid_id), 'assignment:'.$selection->id.':accepted'
            ));

            return $selection;
        } catch (QueryException $exception) {
            if (in_array($exception->errorInfo[0] ?? '', ['23000', '23505', '40001'], true)
                || in_array($exception->errorInfo[1] ?? 0, [1205, 1213], true)) {
                throw ValidationException::withMessages(['bid' => 'The selection could not be saved because the task changed. Refresh and review its current selection.']);
            }
            throw $exception;
        }
    }
}
