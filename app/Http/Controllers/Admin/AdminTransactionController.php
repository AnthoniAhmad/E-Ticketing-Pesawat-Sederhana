<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $bookings = Booking::query()
            ->with(['user', 'flight.airline', 'payment.proofs', 'ticket'])
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.transactions.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'flight.airline', 'flight.originAirport', 'flight.destinationAirport', 'passengers', 'payment.proofs', 'payment.destination', 'ticket']);

        return view('admin.transactions.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->load(['payment', 'ticket']);
            $booking->payment->status = 'approved';
            $booking->payment->paid_at = now();
            $booking->payment->save();

            $booking->status = 'approved';
            $booking->save();

            $booking->ticket->status = 'active';
            $booking->ticket->save();
        });

        return redirect()->route('admin.transactions.show', $booking)->with('success', 'Pembayaran di-approve. Tiket aktif.');
    }

    public function reject(Request $request, Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->load(['payment', 'ticket']);
            $booking->payment->status = 'rejected';
            $booking->payment->save();

            $booking->status = 'rejected';
            $booking->save();

            $booking->ticket->status = 'inactive';
            $booking->ticket->save();
        });

        return redirect()->route('admin.transactions.show', $booking)->with('success', 'Pembayaran di-reject.');
    }
}

