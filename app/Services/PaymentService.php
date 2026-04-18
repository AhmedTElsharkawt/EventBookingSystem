<?php

namespace App\Services;

use App\Models\Booking;
use App\Repositories\PaymentRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PaymentService extends BaseService
{
    public function __construct(PaymentRepository $repository)
    {
        parent::__construct($repository);
    }

    public function process(Booking $booking): Model
    {
        return DB::transaction(function () use ($booking) {
            $amount = $booking->quantity * $booking->ticket->price;

            $success = rand(1, 100) <= 80;

            $data = [
                'booking_id' => $booking->id,
                'amount' => $amount,
                'status' => $success ? 'success' : 'failed',
            ];

            $payment = parent::create($data);

            if ($success) {
                $booking->update(['status' => 'confirmed']);
            }

            return $payment;
        });
    }
}
