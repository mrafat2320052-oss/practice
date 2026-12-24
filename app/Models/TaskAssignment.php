<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TaskAssignment extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['selected_at' => 'datetime'];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(BiddingPost::class, 'post_id');
    }

    public function acceptedBid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'accepted_bid_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class, 'assignment_id');
    }
}
