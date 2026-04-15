<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PaymentDestination;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== $request->user()->id, 403);
        $booking->load(['payment']);

        $selectedId = $request->query('payment_destination_id');
        $selectedId = $selectedId !== null && $selectedId !== '' ? (int) $selectedId : null;

        return view(
            'user.payments.upload',
            array_merge(compact('booking', 'selectedId'), PaymentDestination::activeLists())
        );
    }

    public function store(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== $request->user()->id, 403);
        $booking->load(['payment']);

        $maxBytes = 2 * 1024 * 1024;

        $data = $request->validate(
            [
                'payment_destination_id' => ['required', 'integer', 'exists:payment_destinations,id'],
                'proof' => ['required', 'file', 'max:' . (int) ceil($maxBytes / 1024), 'mimes:jpg,jpeg,png,webp,pdf'],
            ],
            [
                'payment_destination_id.required' => 'Pilih bank atau e-wallet terlebih dahulu, lalu klik untuk melihat nomor rekening.',
            ]
        );

        $destination = PaymentDestination::query()
            ->where('id', $data['payment_destination_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $file = $data['proof'];
        $path = $file->store('payment-proofs', 'public');

        DB::transaction(function () use ($booking, $file, $path, $destination) {
            PaymentProof::create([
                'payment_id' => $booking->payment->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            ]);

            $booking->payment->payment_destination_id = $destination->id;
            $booking->payment->status = 'waiting_verification';
            $booking->payment->save();

            $booking->status = 'waiting_verification';
            $booking->save();
        });

        return redirect()->route('user.bookings.show', $booking)->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}

