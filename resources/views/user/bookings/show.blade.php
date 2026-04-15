@extends('layouts.app')

@section('content')
    <div class="grid grid--2">
        <section class="card">
            <div class="card__head">
                <h1 class="title">Detail Booking</h1>
                <span class="badge">{{ $booking->booking_code }}</span>
            </div>
            <div class="card__body">
                <div style="font-weight:900">{{ $booking->flight->airline->name }} • {{ $booking->flight->flight_number }}</div>
                <div class="muted" style="margin-top:6px">
                    {{ $booking->flight->originAirport->city }} ({{ $booking->flight->originAirport->code }})
                    →
                    {{ $booking->flight->destinationAirport->city }} ({{ $booking->flight->destinationAirport->code }})
                </div>
                <div class="muted" style="margin-top:6px">
                    {{ $booking->flight->departure_date->format('Y-m-d') }} {{ $booking->flight->departure_time }}
                </div>

                <div class="hr"></div>

                <div class="row row--2">
                    <div>
                        <div class="muted">Jumlah kursi</div>
                        <div style="font-weight:900; font-size:18px">{{ $booking->seat_count }}</div>
                    </div>
                    <div>
                        <div class="muted">Total</div>
                        <div style="font-weight:900; font-size:18px">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="hr"></div>

                <div class="muted">Invoice</div>
                <div style="font-weight:900">{{ $booking->payment->invoice_code }}</div>
                <div class="muted" style="margin-top:8px">
                    Status pembayaran:
                    <span class="badge
                        @if($booking->payment->status==='approved') badge--success
                        @elseif($booking->payment->status==='waiting_verification') badge--warning
                        @elseif($booking->payment->status==='rejected') badge--danger
                        @else @endif
                    ">
                        {{ $booking->payment->status }}
                    </span>
                </div>

                <div class="hr"></div>

                <div style="font-weight:900; margin-bottom:8px">Penumpang</div>
                <table class="table">
                    <thead>
                    <tr>
                        <th>Nama</th>
                        <th>ID</th>
                        <th>Lahir</th>
                        <th>Gender</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($booking->passengers as $p)
                        <tr>
                            <td>{{ $p->full_name }}</td>
                            <td class="muted">{{ $p->id_number ?? '-' }}</td>
                            <td class="muted">{{ $p->birth_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="muted">{{ $p->gender ?? '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="card">
            <div class="card__head">
                <div>
                    <div class="muted">Aksi</div>
                    <div style="font-weight:900; font-size:18px; margin-top:4px;">Pembayaran & Tiket</div>
                </div>
            </div>
            <div class="card__body">
                @if($booking->payment->status !== 'approved')
                    @if($booking->payment->status === 'unpaid')
                        @include('user.payments._destination_picker', [
                            'mode' => 'show',
                            'banks' => $banks,
                            'ewallets' => $ewallets,
                            'selectedId' => null,
                        ])
                        <a class="btn btn--primary"
                           style="margin-top:14px"
                           href="{{ route('user.payments.upload', $booking) }}"
                           data-base="{{ route('user.payments.upload', $booking) }}"
                           data-pay-upload-link>
                            Upload bukti pembayaran
                        </a>
                    @elseif($booking->payment->destination)
                        <div class="muted" style="margin-bottom:6px">Tujuan transfer yang dipilih</div>
                        <div style="font-weight:800">{{ $booking->payment->destination->name }}</div>
                        <div class="muted" style="margin-top:6px">a.n. {{ $booking->payment->destination->account_name }}</div>
                        <div class="pay-dest__detail-number" style="margin-top:4px; font-weight:900; font-size:17px">{{ $booking->payment->destination->account_number }}</div>
                        <a class="btn btn--primary" style="margin-top:14px" href="{{ route('user.payments.upload', $booking) }}">Upload / ganti bukti</a>
                    @else
                        <a class="btn btn--primary" href="{{ route('user.payments.upload', $booking) }}">Upload Bukti Pembayaran</a>
                    @endif
                    <div class="muted" style="margin-top:10px">
                        Setelah upload, status menjadi <strong>waiting_verification</strong> dan admin akan memeriksa.
                    </div>
                @else
                    <div class="alert alert--success">Pembayaran disetujui. Tiket bisa dicetak.</div>
                    <a class="btn btn--primary" href="{{ route('user.tickets.print', $booking) }}">Cetak E-Ticket</a>
                @endif

                @if($booking->payment->proofs->count() > 0)
                    <div class="hr"></div>
                    <div class="muted">Bukti terakhir</div>
                    <div style="font-weight:900">{{ $booking->payment->proofs->last()->original_name }}</div>
                @endif
            </div>
        </aside>
    </div>
@endsection

