<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Pipelines\EventFilterPipeline;
use App\Pipelines\SortFilterPipeline;
use App\Services\EventService;
use App\Utils\HttpFoundation\Response;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(private readonly EventService $service)
    {
    }

    public function index(Request $request): Response
    {
        return Response::response(
            message: __(key:'share.request_successfully'),
            data: EventResource::collection($this->service->index(
                filters: [
                    new SortFilterPipeline(sortByColumn: 'id', sortType: 'desc'),
                    new EventFilterPipeline(request: $request),
                ],relations: ['creator']
            ))
        );
    }


    public function store(EventRequest $request): Response
    {
        $event = $this->service->create(data: $request->validated());

        return Response::response(
            message: __(key:'share.created_successfully'),
            data: EventResource::make($event),
        );
    }

    public function show(Event $event): Response
    {
        return Response::response(
            message: __(key:'share.request_successfully'),
            data: EventResource::make($event->load('tickets')),
        );
    }

    public function update(EventRequest $request, Event $event): Response
    {
        //$this->authorize('update', $event);
        $event = $this->service->update(data: $request->validated(), id: $event->id);

        return Response::response(
            message: __(key:'share.updated_successfully'),
            data: EventResource::make($event->load('tickets')),
        );
    }

    public function destroy(Event $event): Response
    {
        //$this->authorize('delete', $event);

        return Response::response(
            message: __(key:'share.deleted_successfully'),
        );
    }
}
