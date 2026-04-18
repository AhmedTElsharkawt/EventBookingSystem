<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBooking
{
    public function handle(Request $request, Closure $next)
    {
        $ticketId = $request->route('ticket');
        $userId = auth()->id();

        $existingPending = \App\Models\Booking::where('user_id', $userId)
            ->where('ticket_id', $ticketId)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return response()->json(['error' => 'Double booking not allowed'], 409);
        }

        return $next($request);
    }
}
