@extends('layouts.app')

@section('content')
    <div class="grid grid--2">
        <section class="card">
            <div class="card__head">
                <h1 class="title">Detail Penerbangan</h1>
                <span class="badge">{{ $flight->flight_number }}</span>
            </div>
            <div class="card__body">
                <div style="font-weight:900; font-size:18px">{{ $flight->airline->name }}</div>
                <div class="muted" style="margin-top:8px">
                    Rute:
                    {{ $flight->originAirport->city }} ({{ $flight->originAirport->code }})
                    →
                    {{ $flight->destinationAirport->city }} ({{ $flight->destinationAirport->code }})
                </div>
                <div class="muted" style="margin-top:8px">
                    Jadwal: {{ $flight->departure_date->format('Y-m-d') }} • {{ $flight->departure_time }} - {{ $flight->arrival_time ?? '-' }}
                </div>
                <div class="muted" style="margin-top:8px">Kursi tersedia: {{ $flight->seats_available }}</div>
                <div class="hr"></div>
                <div style="font-size:26px; font-weight:900">
                    Rp {{ number_format($flight->price, 0, ',', '.') }}
                </div>
                <div class="muted">per kursi</div>
            </div>
        </section>

        <aside class="card">
            <div class="card__head">
                <div>
                    <div class="muted">Lanjut</div>
                    <div style="font-weight:900; font-size:18px; margin-top:4px;">Buat booking</div>
                </div>
            </div>
            <div class="card__body">
                @if(auth()->user()?->role?->slug === 'admin')
                    <div class="alert alert--info" style="margin:0 0 12px">Akun admin tidak dapat memesan tiket. Pantau pemesanan di menu <strong>Monitoring Transaksi</strong>.</div>
                @else
                    <a class="btn btn--primary" href="{{ route('user.bookings.create', $flight) }}">Pilih Kursi & Isi Penumpang</a>
                @endif
                <div class="hr"></div>
                <a class="btn btn--ghost" href="{{ route('user.flights.index') }}">Kembali ke pencarian</a>
            </div>
        </aside>
    </div>
@endsection

