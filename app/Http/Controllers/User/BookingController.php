<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\Flight;
use App\Models\Payment;
use App\Models\PaymentDestination;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);
        abort_if(!$flight->is_active, 404);

        return view('user.bookings.create', compact('flight'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_id' => ['required', 'integer', 'exists:flights,id'],
            'seat_count' => ['required', 'integer', 'min:1', 'max:9'],
            'passengers' => ['required', 'array'],
        ], [
            'flight_id.required' => 'Penerbangan wajib dipilih.',
            'flight_id.exists' => 'Penerbangan tidak ditemukan.',
            'seat_count.required' => 'Jumlah kursi wajib diisi.',
            'seat_count.min' => 'Jumlah kursi minimal 1.',
            'seat_count.max' => 'Jumlah kursi maksimal 9.',
            'passengers.required' => 'Data penumpang wajib diisi.',
            'passengers.array' => 'Format data penumpang tidak valid.',
        ]);

        $seatCount = (int) $data['seat_count'];
        $passengers = collect($request->input('passengers', []))
            ->take($seatCount)
            ->map(function ($passenger): array {
                return [
                    'full_name' => trim((string) ($passenger['full_name'] ?? '')),
                    'id_number' => trim((string) ($passenger['id_number'] ?? '')) ?: null,
                    'birth_date' => $passenger['birth_date'] ?? null,
                    'gender' => $passenger['gender'] ?? null,
                ];
            })
            ->values()
            ->all();

        if (count($passengers) !== $seatCount) {
            return back()
                ->withInput()
                ->withErrors(['passengers' => 'Data penumpang harus diisi terlebih dahulu.']);
        }

        validator(
            ['passengers' => $passengers],
            [
                'passengers' => ['required', 'array', 'size:' . $seatCount],
                'passengers.*.full_name' => ['required', 'string', 'min:3', 'max:120'],
                'passengers.*.id_number' => ['nullable', 'string', 'max:50'],
                'passengers.*.birth_date' => ['nullable', 'date'],
                'passengers.*.gender' => ['nullable', 'in:M,F'],
            ],
            [
                'passengers.size' => 'Jumlah data penumpang harus sama dengan jumlah kursi.',
                'passengers.*.full_name.required' => 'Data penumpang harus diisi terlebih dahulu.',
                'passengers.*.full_name.min' => 'Nama penumpang minimal 3 karakter.',
                'passengers.*.id_number.max' => 'Nomor identitas maksimal 50 karakter.',
                'passengers.*.birth_date.date' => 'Tanggal lahir penumpang tidak valid.',
                'passengers.*.gender.in' => 'Gender penumpang harus M atau F.',
            ]
        )->validate();

        $user = $request->user();

        $booking = DB::transaction(function () use ($data, $user, $passengers) {
            /** @var Flight $flight */
            $flight = Flight::query()->lockForUpdate()->findOrFail($data['flight_id']);
            abort_if(!$flight->is_active, 404);

            $seatCount = (int) $data['seat_count'];
            if ($flight->seats_available < $seatCount) {
                abort(422, 'Kursi tidak mencukupi.');
            }

            $total = $seatCount * (int) $flight->price;

            $booking = new Booking();
            $booking->user_id = $user->id;
            $booking->flight_id = $flight->id;
            $booking->booking_code = 'BOOK-' . strtoupper(bin2hex(random_bytes(4)));
            $booking->seat_count = $seatCount;
            $booking->total_amount = $total;
            $booking->status = 'pending_payment';
            $booking->save();

            foreach ($passengers as $p) {
                BookingPassenger::create([
                    'booking_id' => $booking->id,
                    'full_name' => $p['full_name'],
                    'id_number' => $p['id_number'] ?? null,
                    'birth_date' => $p['birth_date'] ?? null,
                    'gender' => $p['gender'] ?? null,
                ]);
            }

            $payment = new Payment();
            $payment->booking_id = $booking->id;
            $payment->invoice_code = 'INV-' . strtoupper(bin2hex(random_bytes(4)));
            $payment->amount = $total;
            $payment->status = 'unpaid';
            $payment->save();

            $ticket = new Ticket();
            $ticket->booking_id = $booking->id;
            $ticket->user_id = $user->id;
            $ticket->ticket_code = 'TCK-' . strtoupper(bin2hex(random_bytes(4)));
            $ticket->status = 'inactive';
            $ticket->save();

            $flight->seats_available = $flight->seats_available - $seatCount;
            $flight->save();

            return $booking;
        });

        return redirect()->route('user.bookings.show', $booking)->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran dan upload bukti.');
    }

    public function show(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== $request->user()->id && $request->user()?->role?->slug !== 'admin', 403);
        $booking->load(['flight.airline', 'flight.originAirport', 'flight.destinationAirport', 'passengers', 'payment.proofs', 'payment.destination', 'ticket']);

        return view('user.bookings.show', array_merge(compact('booking'), PaymentDestination::activeLists()));
    }

    public function transactions(Request $request)
    {
        $bookings = Booking::query()
            ->with(['flight.airline', 'payment', 'ticket'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('user.transactions.index', compact('bookings'));
    }
}

