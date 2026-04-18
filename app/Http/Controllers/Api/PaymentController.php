<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Jobs\SendBookingConfirmation;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Utils\HttpFoundation\HttpStatus;
use App\Utils\HttpFoundation\Response;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService,
    private readonly BookingService $bookingService,)
    {
    }

    public function process(Request $request, int $bookingId): Response
    {
        $booking = $this->bookingService->find($bookingId);
        if (auth()->id() !== $booking->user_id) {
            return Response::error(
                message: __(key: 'share.error'),
                status: HttpStatus::HTTP_BAD_REQUEST
            );
        }

        if ($booking->status !== 'pending') {
            return Response::error(
                message: __(key: 'share.invalid_status'),
                status: HttpStatus::HTTP_BAD_REQUEST
            );
        }
        $payment = $this->paymentService->process(booking: $booking);
        SendBookingConfirmation::dispatch($booking);

        return Response::response(
            message: __('share.payment_successful'),
            data: PaymentResource::make($payment),
        );
    }

    public function show(Payment $payment): Response
    {
        if (auth()->id() !== $payment->booking->user_id && auth()->user()->role !== 'admin') {
            return Response::error(
                message: __(key: 'share.error'),
                status: HttpStatus::HTTP_BAD_REQUEST
            );
        }

        return Response::response(
            message: __(key: 'share.request_successfully'),
            data: PaymentResource::make($payment->load('booking'))
        );
    }
}
