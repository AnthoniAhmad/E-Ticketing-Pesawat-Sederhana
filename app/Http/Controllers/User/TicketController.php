<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function print(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== $request->user()->id, 403);
        $booking->load(['flight.airline', 'flight.originAirport', 'flight.destinationAirport', 'passengers', 'ticket', 'payment']);

        abort_if($booking->payment?->status !== 'approved' || $booking->ticket?->status !== 'active', 403);

        return view('user.tickets.print', compact('booking'));
    }
}

