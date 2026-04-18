<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_event_as_organizer()
    {
        $user = User::factory()->organizer()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/events', [
                'title' => 'Test Event',
                'description' => 'Desc',
                'date' => now()->addDays(5),
                'location' => 'Test Loc',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'title' => '']);
    }
}
