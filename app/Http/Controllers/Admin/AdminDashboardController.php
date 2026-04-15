<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $kpi = [
            'users' => User::query()->count(),
            'airports' => Airport::query()->count(),
            'airlines' => Airline::query()->count(),
            'flights' => Flight::query()->count(),
            'bookings' => Booking::query()->count(),
            'waiting' => Booking::query()->where('status', 'waiting_verification')->count(),
        ];

        return view('admin.dashboard', compact('kpi'));
    }
}

