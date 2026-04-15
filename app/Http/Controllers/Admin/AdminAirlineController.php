<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;

class AdminAirlineController extends Controller
{
    public function index()
    {
        $airlines = Airline::query()->orderBy('name')->paginate(15);
        return view('admin.airlines.index', compact('airlines'));
    }

    public function create()
    {
        return view('admin.airlines.form', ['airline' => new Airline()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:10', 'unique:airlines,code'],
        ]);
        Airline::create($data);
        return redirect()->route('airlines.index')->with('success', 'Maskapai ditambahkan.');
    }

    public function edit(Airline $airline)
    {
        return view('admin.airlines.form', compact('airline'));
    }

    public function update(Request $request, Airline $airline)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:10', 'unique:airlines,code,' . $airline->id],
        ]);
        $airline->update($data);
        return redirect()->route('airlines.index')->with('success', 'Maskapai diperbarui.');
    }

    public function destroy(Airline $airline)
    {
        $airline->delete();
        return back()->with('success', 'Maskapai dihapus.');
    }
}

