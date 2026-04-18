<?php

// Assuming you need to create BookingFilterPipeline similar to EventFilterPipeline
// app/Pipelines/BookingFilterPipeline.php
namespace App\Pipelines;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;

class BookingFilterPipeline
{
    public function __construct(protected Request $request)
    {
    }

    public function handle(Builder $builder, \Closure $next): Builder
    {
        if ($this->request->has('status')) {
            $builder->where('status', $this->request->status);
        }

        return $next($builder);
    }
}
