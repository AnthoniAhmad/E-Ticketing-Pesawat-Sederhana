<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;

class AdminFlightController extends Controller
{
    public function index()
    {
        $flights = Flight::query()
            ->with(['airline', 'originAirport', 'destinationAirport'])
            ->orderByDesc('departure_date')
            ->orderBy('departure_time')
            ->paginate(15);

        return view('admin.flights.index', compact('flights'));
    }

    public function create()
    {
        return view('admin.flights.form', [
            'flight' => new Flight(['departure_date' => now()->toDateString(), 'capacity' => 180, 'seats_available' => 180, 'price' => 500000, 'is_active' => true]),
            'airlines' => Airline::query()->orderBy('name')->get(),
            'airports' => Airport::query()->orderBy('city')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'airline_id' => ['required', 'integer', 'exists:airlines,id'],
            'origin_airport_id' => ['required', 'integer', 'exists:airports,id', 'different:destination_airport_id'],
            'destination_airport_id' => ['required', 'integer', 'exists:airports,id'],
            'flight_number' => ['required', 'string', 'max:20'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required'],
            'arrival_time' => ['nullable'],
            'price' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
            'seats_available' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = (bool) ($request->input('is_active') ?? false);
        Flight::create($data);

        return redirect()->route('flights.index')->with('success', 'Penerbangan ditambahkan.');
    }

    public function edit(Flight $flight)
    {
        return view('admin.flights.form', [
            'flight' => $flight,
            'airlines' => Airline::query()->orderBy('name')->get(),
            'airports' => Airport::query()->orderBy('city')->get(),
        ]);
    }

    public function update(Request $request, Flight $flight)
    {
        $data = $request->validate([
            'airline_id' => ['required', 'integer', 'exists:airlines,id'],
            'origin_airport_id' => ['required', 'integer', 'exists:airports,id', 'different:destination_airport_id'],
            'destination_airport_id' => ['required', 'integer', 'exists:airports,id'],
            'flight_number' => ['required', 'string', 'max:20'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required'],
            'arrival_time' => ['nullable'],
            'price' => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
            'seats_available' => ['required', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $flight->update($data);

        return redirect()->route('flights.index')->with('success', 'Penerbangan diperbarui.');
    }

    public function destroy(Flight $flight)
    {
        $flight->delete();
        return back()->with('success', 'Penerbangan dihapus.');
    }
}

