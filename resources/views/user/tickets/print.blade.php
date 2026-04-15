@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">E‑Ticket</h1>
            <div class="split">
                <span class="badge badge--success">Aktif</span>
                <button class="btn btn--primary" onclick="window.print()">Print</button>
            </div>
        </div>
        <div class="card__body">
            <div class="row row--2">
                <div>
                    <div class="muted">Kode tiket</div>
                    <div style="font-weight:900; font-size:20px">{{ $booking->ticket->ticket_code }}</div>
                </div>
                <div>
                    <div class="muted">Kode booking</div>
                    <div style="font-weight:900; font-size:20px">{{ $booking->booking_code }}</div>
                </div>
            </div>

            <div class="hr"></div>

            <div style="font-weight:900">{{ $booking->flight->airline->name }} • {{ $booking->flight->flight_number }}</div>
            <div class="muted" style="margin-top:6px">
                {{ $booking->flight->originAirport->city }} ({{ $booking->flight->originAirport->code }})
                →
                {{ $booking->flight->destinationAirport->city }} ({{ $booking->flight->destinationAirport->code }})
            </div>
            <div class="muted" style="margin-top:6px">
                {{ $booking->flight->departure_date->format('Y-m-d') }} • {{ $booking->flight->departure_time }} - {{ $booking->flight->arrival_time ?? '-' }}
            </div>

            <div class="hr"></div>

            <div style="font-weight:900; margin-bottom:8px">Daftar penumpang</div>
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

            <div class="muted" style="margin-top:10px">
                Ini adalah halaman print (bisa disimpan PDF dari dialog print browser).
            </div>
        </div>
    </section>
@endsection

