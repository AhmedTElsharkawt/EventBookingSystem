<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Ticket;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_success()
    {
        $service = new PaymentService();
        $ticket = Ticket::factory()->create(['price' => 100]);
        $booking = Booking::factory()->create(['ticket_id' => $ticket->id, 'quantity' => 2]);

        $result = $service->process($booking);

        $this->assertTrue($result['success']);
        $this->assertEquals(200, $result['payment']->amount);
    }
}
