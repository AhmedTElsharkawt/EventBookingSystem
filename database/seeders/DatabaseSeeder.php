<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::factory(2)->admin()->create(['password' => bcrypt('12345678')]);

        $organizers = User::factory(3)->organizer()->create(['password' => bcrypt('12345678')]);

        User::factory(10)->customer()->create(['password' => bcrypt('12345678')]);

        foreach ($organizers as $organizer) {
            Event::factory(1)->create(['created_by' => $organizer->id]);
        }

        Ticket::factory(15)->create();

        Booking::factory(20)->create();

        Booking::all()->each(function ($booking) {
            Payment::factory()->create(['booking_id' => $booking->id]);
        });
    }
}
