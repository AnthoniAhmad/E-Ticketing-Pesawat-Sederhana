@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Penerbangan</h1>
            <a class="btn btn--primary" href="{{ route('flights.create') }}">Tambah</a>
        </div>
        <div class="card__body">
            <table class="table">
                <thead><tr><th>Maskapai</th><th>Rute</th><th>Tanggal</th><th>Jam</th><th>Harga</th><th>Kursi</th><th>Aktif</th><th></th></tr></thead>
                <tbody>
                @foreach($flights as $f)
                    <tr>
                        <td>
                            <div style="font-weight:900">{{ $f->airline->name }}</div>
                            <div class="muted">{{ $f->flight_number }}</div>
                        </td>
                        <td class="muted">
                            {{ $f->originAirport->code }} → {{ $f->destinationAirport->code }}
                        </td>
                        <td class="muted">{{ $f->departure_date->format('Y-m-d') }}</td>
                        <td class="muted">{{ $f->departure_time }} - {{ $f->arrival_time ?? '-' }}</td>
                        <td style="font-weight:900">Rp {{ number_format($f->price, 0, ',', '.') }}</td>
                        <td class="muted">{{ $f->seats_available }}/{{ $f->capacity }}</td>
                        <td><span class="badge">{{ $f->is_active ? 'yes' : 'no' }}</span></td>
                        <td style="white-space:nowrap">
                            <a class="btn" href="{{ route('flights.edit', $f) }}">Edit</a>
                            <form method="post" action="{{ route('flights.destroy', $f) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px">{{ $flights->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection

