<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Event;
use App\Models\Ticket;
use App\Pipelines\TicketFilterPipeline;
use App\Pipelines\SortFilterPipeline;
use App\Services\TicketService;
use App\Utils\HttpFoundation\Response;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private readonly TicketService $service)
    {
    }


    public function index(Request $request): Response
    {
        return Response::response(
            message: __(key:'share.request_successfully'),
            data: TicketResource::collection($this->service->index(
                filters: [
                    new SortFilterPipeline(sortByColumn: 'id', sortType: 'desc'),
                    new TicketFilterPipeline(request: $request),
                ],relations: ['event']
            ))
        );
    }


    public function store(TicketRequest $request, Event $event): Response
    {
        $ticket = $this->service->create(data: array_merge($request->validated(), ['event_id' => $event->id]));

        return Response::response(
            message: __(key:'share.created_successfully'),
            data: TicketResource::make($ticket),
        );
    }

    public function show(Ticket $ticket): Response
    {
        return Response::response(
            message: __(key:'share.request_successfully'),
            data: TicketResource::make($ticket->load('event')),
        );
    }

    public function update(TicketRequest $request, Ticket $ticket): Response
    {
        //$this->authorize('update', $ticket);
        $ticket = $this->service->update(data: $request->validated(), id: $ticket->id);

        return Response::response(
            message: __(key:'share.updated_successfully'),
            data: TicketResource::make($ticket->load('event')),
        );
    }

    public function destroy(Ticket $ticket): Response
    {
        //$this->authorize('delete', $ticket);

        return Response::response(
            message: __(key:'share.deleted_successfully'),
        );
    }
}
