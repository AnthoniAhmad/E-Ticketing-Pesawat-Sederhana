@extends('layouts.app')

@section('content')
    <div class="grid grid--2">
        <section class="card">
            <div class="card__head">
                <h1 class="title">Detail Transaksi</h1>
                <span class="badge">{{ $booking->booking_code }}</span>
            </div>
            <div class="card__body">
                <div class="muted">User</div>
                <div style="font-weight:900">{{ $booking->user->name }}</div>
                <div class="muted">{{ $booking->user->email }}</div>

                <div class="hr"></div>

                <div class="muted">Penerbangan</div>
                <div style="font-weight:900">{{ $booking->flight->airline->name }} • {{ $booking->flight->flight_number }}</div>
                <div class="muted" style="margin-top:6px">
                    {{ $booking->flight->originAirport->city }} ({{ $booking->flight->originAirport->code }})
                    →
                    {{ $booking->flight->destinationAirport->city }} ({{ $booking->flight->destinationAirport->code }})
                </div>

                <div class="hr"></div>

                <div class="row row--2">
                    <div>
                        <div class="muted">Invoice</div>
                        <div style="font-weight:900">{{ $booking->payment->invoice_code }}</div>
                    </div>
                    <div>
                        <div class="muted">Amount</div>
                        <div style="font-weight:900">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="muted" style="margin-top:10px">
                    Status: <span class="badge">{{ $booking->payment->status }}</span>
                </div>

                @if($booking->payment->destination)
                    <div class="hr"></div>
                    <div class="muted">Tujuan transfer (dipilih penumpang)</div>
                    <div style="font-weight:900">{{ $booking->payment->destination->name }}</div>
                    <div class="muted" style="margin-top:4px">a.n. {{ $booking->payment->destination->account_name }}</div>
                    <div style="font-weight:900; margin-top:6px">{{ $booking->payment->destination->account_number }}</div>
                @endif

                <div class="hr"></div>

                <div style="font-weight:900; margin-bottom:8px">Bukti pembayaran</div>
                @forelse($booking->payment->proofs as $p)
                    <div class="card" style="margin-bottom:10px">
                        <div class="card__body">
                            <div style="font-weight:900">{{ $p->original_name }}</div>
                            <div class="muted">{{ $p->mime_type }} • {{ number_format($p->file_size/1024, 0) }} KB</div>
                            <div class="muted" style="margin-top:6px">
                                File: <code>{{ $p->file_path }}</code> (tersimpan di storage publik)
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="muted">Belum ada bukti.</div>
                @endforelse
            </div>
        </section>

        <aside class="card">
            <div class="card__head">
                <div>
                    <div class="muted">Aksi admin</div>
                    <div style="font-weight:900; font-size:18px; margin-top:4px;">Verifikasi pembayaran</div>
                </div>
            </div>
            <div class="card__body">
                <form method="post" action="{{ route('admin.transactions.approve', $booking) }}" style="display:inline">
                    @csrf
                    <button class="btn btn--primary" type="submit">Approve</button>
                </form>
                <form method="post" action="{{ route('admin.transactions.reject', $booking) }}" style="display:inline">
                    @csrf
                    <button class="btn btn--danger" type="submit">Reject</button>
                </form>

                <div class="hr"></div>
                <div class="muted">Tiket</div>
                <div style="font-weight:900">{{ $booking->ticket->ticket_code }}</div>
                <div class="muted">Status: {{ $booking->ticket->status }}</div>
            </div>
        </aside>
    </div>
@endsection

