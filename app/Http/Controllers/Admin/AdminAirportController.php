<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;

class AdminAirportController extends Controller
{
    public function index()
    {
        $airports = Airport::query()->orderBy('city')->paginate(15);
        return view('admin.airports.index', compact('airports'));
    }

    public function create()
    {
        return view('admin.airports.form', ['airport' => new Airport()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:airports,code'],
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:120'],
        ]);

        Airport::create($data);
        return redirect()->route('airports.index')->with('success', 'Bandara ditambahkan.');
    }

    public function edit(Airport $airport)
    {
        return view('admin.airports.form', compact('airport'));
    }

    public function update(Request $request, Airport $airport)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:airports,code,' . $airport->id],
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:120'],
        ]);

        $airport->update($data);
        return redirect()->route('airports.index')->with('success', 'Bandara diperbarui.');
    }

    public function destroy(Airport $airport)
    {
        $airport->delete();
        return back()->with('success', 'Bandara dihapus.');
    }
}

