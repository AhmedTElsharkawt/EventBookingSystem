<?php

namespace App\Services;

use App\Repositories\EventRepository;

class EventService extends BaseService
{
    public function __construct(EventRepository $repository)
    {
        parent::__construct($repository);
    }
}
