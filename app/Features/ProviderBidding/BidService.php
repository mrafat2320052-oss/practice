<?php

namespace App\Features\ProviderBidding;

use App\Models\Bid;
use App\Models\BiddingPost;
use App\Models\User;
use App\Notifications\TaskEventNotification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BidService
{
    public function submit(User $provider, int $postId, array $data): Bid
    {
        abort_unless($provider->account_type === 'provider', 403);

        try {
            $bid = DB::transaction(function () use ($provider, $postId, $data) {
                // Customer edits/closure and provider mutations all lock the same post first.
                $post = BiddingPost::lockForUpdate()->findOrFail($postId);
                if (! $post->canReceiveBids()) {
                    throw ValidationException::withMessages(['task' => 'This task is no longer open for proposals.']);
                }
                if ($post->bids()->where('provider_id', $provider->id)->exists()) {
                    throw ValidationException::withMessages(['bid' => 'You already have a proposal for this task. Withdrawn proposals cannot be resubmitted.']);
                }

                // Explicitly assign identity/state; never pass request identity fields into Eloquent.
                return $provider->bids()->create([
                    'post_id' => $post->id, 'amount' => $data['amount'],
                    'message' => $data['message'], 'status' => 'submitted',
                ]);
            }, 3);

            $bid->load('post.customer');
            $bid->post->customer->notify(new TaskEventNotification(
                'bid_submitted', 'A provider submitted a proposal', $bid->post->title,
                route('customer.bids.index', $bid->post_id), 'bid:'.$bid->id.':submitted'
            ));

            return $bid;
        } catch (UniqueConstraintViolationException $exception) {
            // The database unique key remains the final guard, including racing submissions.
            throw ValidationException::withMessages(['bid' => 'You already have a proposal for this task.']);
        }
    }

    public function withdraw(User $provider, int $bidId): Bid
    {
        abort_unless($provider->account_type === 'provider', 403);
        // Scope before exposing the related task or acquiring locks on someone else's bid.
        $ownedBid = $provider->bids()->findOrFail($bidId);

        return DB::transaction(function () use ($provider, $ownedBid) {
            $post = BiddingPost::lockForUpdate()->findOrFail($ownedBid->post_id);
            $bid = $provider->bids()->lockForUpdate()->findOrFail($ownedBid->id);
            $bid->setRelation('post', $post);
            if (! $bid->canWithdraw()) {
                throw ValidationException::withMessages(['bid' => 'Only submitted proposals on open tasks with a future bidding deadline and a current or future service date can be withdrawn.']);
            }
            $bid->status = 'withdrawn';
            $bid->save();

            return $bid;
        }, 3);
    }
}
