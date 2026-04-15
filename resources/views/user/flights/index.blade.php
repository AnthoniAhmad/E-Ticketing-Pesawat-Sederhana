@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Cari Penerbangan</h1>
            <span class="badge">{{ auth()->user()?->role?->slug === 'admin' ? 'Baca saja' : 'User' }}</span>
        </div>
        <div class="card__body">
            <form class="form" method="get" action="{{ route('user.flights.index') }}">
                <div class="row row--2">
                    <label>
                        Kota Asal (Bandara)
                        <select name="origin">
                            <option value="">-- pilih --</option>
                            @foreach($airports as $a)
                                <option value="{{ $a->id }}" @selected($filters['origin']==(string)$a->id)>
                                    {{ $a->city }} ({{ $a->code }}) - {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Kota Tujuan (Bandara)
                        <select name="destination">
                            <option value="">-- pilih --</option>
                            @foreach($airports as $a)
                                <option value="{{ $a->id }}" @selected($filters['destination']==(string)$a->id)>
                                    {{ $a->city }} ({{ $a->code }}) - {{ $a->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="row row--2">
                    <label>
                        Tanggal Berangkat
                        <input type="date" name="date" value="{{ $filters['date'] }}">
                    </label>
                    <div class="split" style="align-items:end">
                        <button class="btn btn--primary" type="submit">Cari</button>
                        <a class="btn btn--ghost" href="{{ route('user.flights.index') }}">Reset</a>
                    </div>
                </div>
            </form>

            <div class="hr"></div>

            <table class="table">
                <thead>
                <tr>
                    <th>Penerbangan</th>
                    <th>Rute</th>
                    <th>Jadwal</th>
                    <th>Harga</th>
                    <th>Kursi</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($flights as $f)
                    <tr>
                        <td>
                            <div style="font-weight:900">{{ $f->airline->name }}</div>
                            <div class="muted">{{ $f->flight_number }}</div>
                        </td>
                        <td class="muted">
                            {{ $f->originAirport->city }} ({{ $f->originAirport->code }})
                            →
                            {{ $f->destinationAirport->city }} ({{ $f->destinationAirport->code }})
                        </td>
                        <td class="muted">
                            {{ $f->departure_date->format('Y-m-d') }}<br>
                            {{ $f->departure_time }} - {{ $f->arrival_time ?? '-' }}
                        </td>
                        <td style="font-weight:900">Rp {{ number_format($f->price, 0, ',', '.') }}</td>
                        <td><span class="badge">{{ $f->seats_available }} tersedia</span></td>
                        <td style="white-space:nowrap">
                            <a class="btn btn--primary" href="{{ route('user.flights.show', $f) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">Tidak ada penerbangan.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div style="margin-top:12px">
                {{ $flights->links('vendor.pagination.anthoni') }}
            </div>
        </div>
    </section>
@endsection

