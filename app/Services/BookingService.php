<?php

namespace App\Services;

use App\Repositories\BookingRepository;

class BookingService extends BaseService
{
    public function __construct(BookingRepository $repository)
    {
        parent::__construct($repository);
    }
}
