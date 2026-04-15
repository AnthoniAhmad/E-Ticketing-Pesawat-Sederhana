@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Admin Dashboard</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            <div class="grid" style="grid-template-columns: repeat(3, 1fr); gap:12px">
                <div class="card"><div class="card__body"><div class="muted">Users</div><div style="font-weight:900; font-size:22px">{{ $kpi['users'] }}</div></div></div>
                <div class="card"><div class="card__body"><div class="muted">Bandara</div><div style="font-weight:900; font-size:22px">{{ $kpi['airports'] }}</div></div></div>
                <div class="card"><div class="card__body"><div class="muted">Maskapai</div><div style="font-weight:900; font-size:22px">{{ $kpi['airlines'] }}</div></div></div>
                <div class="card"><div class="card__body"><div class="muted">Penerbangan</div><div style="font-weight:900; font-size:22px">{{ $kpi['flights'] }}</div></div></div>
                <div class="card"><div class="card__body"><div class="muted">Booking</div><div style="font-weight:900; font-size:22px">{{ $kpi['bookings'] }}</div></div></div>
                <div class="card"><div class="card__body"><div class="muted">Menunggu Verifikasi</div><div style="font-weight:900; font-size:22px">{{ $kpi['waiting'] }}</div></div></div>
            </div>

            <div class="hr"></div>
            <div class="split">
                <a class="btn" href="{{ route('airports.index') }}">CRUD Bandara</a>
                <a class="btn" href="{{ route('airlines.index') }}">CRUD Maskapai</a>
                <a class="btn" href="{{ route('flights.index') }}">CRUD Penerbangan</a>
                <a class="btn" href="{{ route('payment-destinations.index') }}">Rekening pembayaran</a>
                <a class="btn btn--primary" href="{{ route('admin.transactions.index') }}">Transaksi</a>
            </div>
        </div>
    </section>
@endsection

