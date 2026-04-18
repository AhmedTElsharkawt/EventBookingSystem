<?php

namespace App\Pipelines;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TicketFilterPipeline
{
    public function __construct(private readonly Request $request)
    {

    }

    public function handle(Builder $query, \Closure $next)
    {
        if ($this->request->filled('name')) {
            $query->where('name', 'like', '%'.$this->request->name.'%');
        }
        return $next($query);
    }
}
