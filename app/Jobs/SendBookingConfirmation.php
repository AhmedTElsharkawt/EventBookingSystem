<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Notifications\BookingConfirmed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBookingConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Booking $booking)
    {
        //
    }

    public function handle(): void
    {
        $this->booking->user->notify(new BookingConfirmed($this->booking));
    }
}
