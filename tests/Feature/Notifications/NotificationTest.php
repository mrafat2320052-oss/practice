<?php

namespace Tests\Feature\Notifications;

use App\Features\BidAcceptance\BidAcceptanceService;
use App\Features\BiddingPosts\ManageBiddingPost;
use App\Features\ProviderBidding\BidService;
use App\Features\Notifications\TaskNotificationService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function task(User $customer): \App\Models\BiddingPost
    {
        return $customer->biddingPosts()->create([
            'title' => 'Repair kitchen tap', 'category' => 'plumbing', 'description' => 'Repair the leaking kitchen tap and inspect the pipe connections.',
            'location' => 'Dhaka', 'budget_min' => 500, 'budget_max' => 2000,
            'preferred_date' => today()->addDays(3), 'bidding_deadline' => now()->addDay(),
        ]);
    }

    public function test_new_task_notifies_every_provider_once_after_creation(): void
    {
        $customer = User::factory()->create();
        $providerOne = User::factory()->create(['account_type' => 'provider']);
        $providerTwo = User::factory()->create(['account_type' => 'provider']);
        $data = [
            'action' => 'save', 'title' => 'Repair a kitchen tap', 'category' => 'plumbing',
            'description' => 'Repair the leaking tap and check the kitchen pipe connections carefully.',
            'location' => 'Dhaka', 'budget_min' => 500, 'budget_max' => 2000,
            'preferred_date' => today()->addDays(3)->format('Y-m-d'),
            'bidding_deadline' => now()->addDay()->format('Y-m-d\\TH:i'),
        ];

        $task = app(ManageBiddingPost::class)->handle($customer, $data);

        foreach ([$providerOne, $providerTwo] as $provider) {
            $this->assertSame(1, $provider->notifications()->count());
            $notification = $provider->notifications()->firstOrFail();
            $this->assertSame('task_opened', $notification->data['event']);
            $this->assertSame('task:'.$task->id.':opened', $notification->data['deduplication_key']);
        }
        $this->assertSame(0, $customer->notifications()->count());
        app(TaskNotificationService::class)->newTaskAvailable($task);
        $this->assertSame(1, $providerOne->notifications()->count());
        $this->assertSame(1, $providerTwo->notifications()->count());
        $this->actingAs($providerOne)->get(route('notifications.index'))->assertOk()
            ->assertSee('A new task is available')->assertSee($task->title)
            ->assertSee('Notifications')->assertSee('aria-current="page"', false);
    }

    public function test_bid_submission_notifies_only_task_owner_and_repeat_submission_is_rejected(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $provider = User::factory()->create(['account_type' => 'provider']);
        $task = $this->task($customer);
        $data = ['amount' => 900, 'message' => 'I can repair the tap and check the connections safely.'];

        $bid = app(BidService::class)->submit($provider, $task->id, $data);

        $this->assertSame(1, $customer->notifications()->count());
        $this->assertSame(0, $otherCustomer->notifications()->count());
        $this->assertSame('bid:'.$bid->id.':submitted', $customer->notifications()->first()->data['deduplication_key']);
        try {
            app(BidService::class)->submit($provider, $task->id, $data);
            $this->fail('A repeated bid must be rejected.');
        } catch (\Illuminate\Validation\ValidationException) {
            $this->assertSame(1, $customer->notifications()->count());
        }
    }

    public function test_selection_notifies_selected_provider_once_and_mark_read_checks_ownership(): void
    {
        $customer = User::factory()->create();
        $provider = User::factory()->create(['account_type' => 'provider']);
        $stranger = User::factory()->create(['account_type' => 'provider']);
        $task = $this->task($customer);
        $bid = $provider->bids()->create(['post_id' => $task->id, 'amount' => 900, 'message' => 'I can complete this repair with care.', 'status' => 'submitted']);

        app(BidAcceptanceService::class)->accept($customer, $task->id, $bid->id);

        $notification = $provider->notifications()->firstOrFail();
        $this->assertSame(0, $customer->notifications()->count());
        $this->assertSame(0, $stranger->notifications()->count());
        try {
            app(BidAcceptanceService::class)->accept($customer, $task->id, $bid->id);
            $this->fail('A repeated selection must be rejected.');
        } catch (\Illuminate\Validation\ValidationException) {
            $this->assertSame(1, $provider->notifications()->count());
        }

        $this->actingAs($stranger)->patch(route('notifications.read', $notification->id))->assertNotFound();
        $this->assertNull($notification->fresh()->read_at);
        $this->actingAs($provider)->get(route('notifications.index'))->assertOk()->assertSee('Repair kitchen tap')->assertSee('1 unread');
        $this->patch(route('notifications.read', $notification->id))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
        $this->get(route('notifications.index'))->assertSee('0 unread');
    }
}
