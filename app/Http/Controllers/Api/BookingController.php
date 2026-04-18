<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Ticket;
use App\Pipelines\BookingFilterPipeline;
use App\Pipelines\SortFilterPipeline;
use App\Services\BookingService;
use App\Utils\HttpFoundation\HttpStatus;
use App\Utils\HttpFoundation\Response;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $service)
    {
    }

    public function index(Request $request): Response
    {
        return Response::response(
            message: __(key: 'share.request_successfully'),
            data: BookingResource::collection($this->service->index(
                filters: [
                    new SortFilterPipeline(sortByColumn: 'id', sortType: 'desc'),
                    new BookingFilterPipeline(request: $request),
                ],
                relations: ['ticket.event', 'payment'],
                scopes: [function ($query) {
                    return $query->where('user_id', auth()->id());
                }]
            ))
        );
    }

    public function store(BookingRequest $request, Ticket $ticket): Response
    {
        $data = array_merge($request->validated() , ['user_id' => auth()->id(), 'ticket_id' => $ticket->id, 'status' => 'pending']);

        $booking = $this->service->create(data: $data);

        return Response::response(
            message: __(key: 'share.created_successfully'),
            data: BookingResource::make($booking->load('ticket.event')),
        );
    }

    public function cancel(BookingRequest $request, Booking $booking): Response
    {
        if (auth()->id() !== $booking->user_id) {
            return Response::error(
                message: 'Not Belong To You',
                status: HttpStatus::HTTP_BAD_REQUEST
            );
        }

        if ($booking->status === 'cancelled') {
            return Response::error(
                message: __(key: 'share.already_cancelled'),
                status: HttpStatus::HTTP_BAD_REQUEST
            );
        }

        $booking = $this->service->update(data: ['status' => 'cancelled'], id: $booking->id);

        return Response::response(
            message: __(key: 'share.updated_successfully'),
            data: BookingResource::make($booking)
        );
    }
}
