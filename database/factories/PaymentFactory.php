<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $booking = Booking::factory()->create();
        return [
            'booking_id' => $booking->id,
            'amount' => $booking->quantity * $booking->ticket->price,
            'status' => fake()->randomElement(['success', 'failed', 'refunded']),
        ];
    }
}
