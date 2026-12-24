<?php

namespace Tests\Feature\Messaging;

use App\Models\TaskAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessagingTest extends TestCase
{
    use RefreshDatabase;

    private function assignment(): array
    {
        $customer = User::factory()->create();
        $provider = User::factory()->create(['account_type' => 'provider']);
        $task = $customer->biddingPosts()->create([
            'title' => 'Repair kitchen tap', 'category' => 'plumbing', 'description' => 'Repair the leaking kitchen tap and inspect the pipe connections.',
            'location' => 'Dhaka', 'budget_min' => 500, 'budget_max' => 2000,
            'preferred_date' => today()->addDays(3), 'bidding_deadline' => now()->addDay(),
        ]);
        $bid = $provider->bids()->create([
            'post_id' => $task->id, 'amount' => 900, 'message' => 'I can repair this tap safely and check the connections.', 'status' => 'submitted',
        ]);
        $assignment = TaskAssignment::create([
            'post_id' => $task->id, 'accepted_bid_id' => $bid->id, 'provider_id' => $provider->id,
            'selected_at' => now(), 'status' => 'selected',
        ]);

        return [$customer, $provider, User::factory()->create(), $task, $assignment];
    }

    public function test_only_assigned_customer_and_provider_can_open_and_send_messages(): void
    {
        [$customer, $provider, $stranger, $task, $assignment] = $this->assignment();

        $this->actingAs($customer)->get(route('messages.index'))->assertOk()
            ->assertSee('Messages')->assertSee('aria-current="page"', false)->assertSee(route('messages.index'));
        $this->actingAs($provider)->get(route('messages.index'))->assertOk()
            ->assertSee('Messages')->assertSee('aria-current="page"', false)->assertSee(route('messages.index'));
        $this->actingAs($customer)->get(route('messages.show', $assignment->id))->assertOk()->assertSee($task->title)
            ->assertSee('messages.css')->assertSee('messages.js');
        $conversation = $assignment->fresh()->conversation;
        $this->actingAs($stranger)->get(route('messages.show', $assignment->id))->assertForbidden();
        $this->post(route('messages.store', 99999), ['body' => 'A private message'])->assertNotFound();
        $this->post(route('messages.store', $conversation->id), ['body' => 'A private message'])->assertForbidden();

        $this->actingAs($customer)->post(route('messages.store', $conversation->id), ['body' => 'I will be home at 10 am.'])
            ->assertRedirect(route('messages.show', $assignment->id));
        $this->actingAs($provider)->post(route('messages.store', $conversation->id), ['body' => 'Thank you, I will arrive at 10 am.'])
            ->assertRedirect(route('messages.show', $assignment->id));
        $this->actingAs($customer)->post(route('messages.store', $conversation->id), ['body' => '<script>alert(1)</script>'])
            ->assertRedirect(route('messages.show', $assignment->id));
        $this->assertDatabaseCount('messages', 3);
        $this->assertSame(2, $provider->notifications()->count());
        $this->assertSame(1, $customer->notifications()->count());
        $this->assertDatabaseHas('messages', ['conversation_id' => $conversation->id, 'sender_id' => $customer->id, 'body' => 'I will be home at 10 am.']);
        $this->actingAs($provider)->get(route('provider.dashboard'))->assertOk()
            ->assertSee('Unread task messages')->assertSee('New message from '.$customer->name)->assertSee($task->title);
        $this->get(route('messages.show', $assignment->id))->assertOk()
            ->assertSee('I will be home at 10 am.')->assertSee('Thank you, I will arrive at 10 am.')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->assertSame(0, $provider->unreadNotifications()->count());
    }

    public function test_blank_and_overlong_message_bodies_are_rejected(): void
    {
        [$customer, , , , $assignment] = $this->assignment();
        $this->actingAs($customer)->get(route('messages.show', $assignment->id));
        $conversation = $assignment->fresh()->conversation;

        $this->post(route('messages.store', $conversation->id), ['body' => " \n\t "])->assertSessionHasErrors('body');
        $this->post(route('messages.store', $conversation->id), ['body' => str_repeat('x', 4001)])->assertSessionHasErrors('body');
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_history_is_paginated_and_chronological_with_timestamps(): void
    {
        [$customer, , , $task, $assignment] = $this->assignment();
        $this->actingAs($customer)->get(route('messages.show', $assignment->id));
        $conversation = $assignment->fresh()->conversation;
        for ($number = 1; $number <= 31; $number++) {
            $conversation->messages()->create([
                'sender_id' => $customer->id,
                'body' => 'Message '.$number,
                'created_at' => now()->addSeconds($number),
            ]);
        }

        $this->get(route('messages.show', $assignment->id))->assertOk()
            ->assertSee('Message 1')->assertSee('Message 30')->assertDontSee('Message 31')
            ->assertSee('datetime=', false)->assertSee('Next');
        $this->get(route('messages.show', $assignment->id).'?page=2')->assertOk()
            ->assertSee('Message 31')->assertDontSee('Message 1');
        $this->actingAs($customer)->get(route('messages.index'))->assertOk()->assertSee($task->title);
    }
}
