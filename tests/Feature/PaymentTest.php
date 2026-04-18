<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_payment()
    {
        $user = User::factory()->customer()->create();
        $token = $user->createToken('test')->plainTextToken;
        $ticket = Ticket::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id, 'ticket_id' => $ticket->id, 'quantity' => 1, 'status' => 'pending']);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/bookings/{$booking->id}/payment");

        $response->assertStatus(200);
    }
}
