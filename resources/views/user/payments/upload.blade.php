@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:720px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">Upload Bukti Pembayaran</h1>
            <span class="badge">{{ $booking->booking_code }}</span>
        </div>
        <div class="card__body">
            <div class="muted">
                Invoice: <strong>{{ $booking->payment->invoice_code }}</strong> •
                Total: <strong>Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</strong>
            </div>

            <div class="hr"></div>

            <p class="muted" style="margin:0 0 12px">Pilih <strong>Transfer bank</strong> atau <strong>E-Wallet</strong>, lalu klik salah satu nama untuk melihat nomor rekening / ID. Setelah itu unggah bukti transfer.</p>

            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ route('user.payments.store', $booking) }}" enctype="multipart/form-data">
                @csrf
                @include('user.payments._destination_picker', [
                    'mode' => 'upload',
                    'banks' => $banks,
                    'ewallets' => $ewallets,
                    'selectedId' => $selectedId ?? null,
                ])

                <div class="hr"></div>

                <label>
                    File bukti pembayaran (JPG/PNG/WEBP/PDF, max 2MB)
                    <input data-autofocus type="file" name="proof" required>
                </label>
                <div class="split">
                    <button class="btn btn--primary" type="submit">Upload</button>
                    <a class="btn btn--ghost" href="{{ route('user.bookings.show', $booking) }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection

