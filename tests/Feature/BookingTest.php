<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_ticket()
    {
        $user = User::factory()->customer()->create();
        $token = $user->createToken('test')->plainTextToken;
        $ticket = Ticket::factory()->create(['quantity' => 10]);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/tickets/{$ticket->id}/bookings", ['quantity' => 2]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'status']);
    }
}
