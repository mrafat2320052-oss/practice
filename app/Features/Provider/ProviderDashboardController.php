<?php

namespace App\Features\Provider;

use App\Models\BiddingPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProviderDashboardController
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $stats = [
            'Available tasks' => BiddingPost::available()->count(),
            'Total bids' => $user->bids()->count(),
            'Submitted bids' => $user->bids()->where('status', 'submitted')->count(),
            'Withdrawn bids' => $user->bids()->where('status', 'withdrawn')->count(),
            'Accepted selections' => $user->selections()->count(),
        ];

        return view('features.provider.dashboard', [
            'stats' => $stats, 'profile' => $user->providerProfile,
            'tasks' => BiddingPost::available()->latest('created_at')->latest('id')->limit(4)->get(),
            'recentBids' => $user->bids()->with('post.selection')->latest('created_at')->latest('id')->limit(3)->get(),
            'recentMessages' => $user->unreadNotifications()->where('data->event', 'message_received')->latest()->limit(5)->get(),
            'categories' => config('tasks.categories'), 'activePage' => 'dashboard', 'pageLabel' => 'Provider dashboard',
        ]);
    }
}
