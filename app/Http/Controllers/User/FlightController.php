<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $airports = Airport::query()->orderBy('city')->orderBy('code')->get();

        $q = Flight::query()
            ->with(['airline', 'originAirport', 'destinationAirport'])
            ->where('is_active', true)
            ->where('seats_available', '>', 0);

        $origin = $request->string('origin')->toString();
        $destination = $request->string('destination')->toString();
        $date = $request->string('date')->toString();

        if ($origin !== '') {
            $q->where('origin_airport_id', (int) $origin);
        }
        if ($destination !== '') {
            $q->where('destination_airport_id', (int) $destination);
        }
        if ($date !== '') {
            $q->whereDate('departure_date', $date);
        }

        $flights = $q->orderBy('departure_date')->orderBy('departure_time')->paginate(10)->withQueryString();

        return view('user.flights.index', [
            'airports' => $airports,
            'flights' => $flights,
            'filters' => ['origin' => $origin, 'destination' => $destination, 'date' => $date],
        ]);
    }

    public function show(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);

        abort_if(!$flight->is_active, 404);

        return view('user.flights.show', compact('flight'));
    }
}

