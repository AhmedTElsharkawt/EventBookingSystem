<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): ?array
    {
        if (is_null($this->resource)) {
            return [];
        }

        return [
            'id' => $this->id,
            'type' => $this->type,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'location' => $this->location,
            'event' => EventResource::make($this->whenLoaded('event')),
        ];
    }
}
