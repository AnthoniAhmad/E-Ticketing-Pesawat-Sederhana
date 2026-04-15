@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:980px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">{{ $flight->exists ? 'Edit Penerbangan' : 'Tambah Penerbangan' }}</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ $flight->exists ? route('flights.update', $flight) : route('flights.store') }}">
                @csrf
                @if($flight->exists) @method('PUT') @endif

                <div class="row row--2">
                    <label>Maskapai
                        <select name="airline_id" required>
                            @foreach($airlines as $a)
                                <option value="{{ $a->id }}" @selected(old('airline_id', $flight->airline_id)==$a->id)>{{ $a->name }} ({{ $a->code }})</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Nomor penerbangan
                        <input data-autofocus name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" required>
                    </label>
                </div>

                <div class="row row--2">
                    <label>Bandara asal
                        <select name="origin_airport_id" required>
                            @foreach($airports as $a)
                                <option value="{{ $a->id }}" @selected(old('origin_airport_id', $flight->origin_airport_id)==$a->id)>{{ $a->city }} ({{ $a->code }})</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Bandara tujuan
                        <select name="destination_airport_id" required>
                            @foreach($airports as $a)
                                <option value="{{ $a->id }}" @selected(old('destination_airport_id', $flight->destination_airport_id)==$a->id)>{{ $a->city }} ({{ $a->code }})</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="row row--2">
                    <label>Tanggal berangkat
                        <input type="date" name="departure_date" value="{{ old('departure_date', optional($flight->departure_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
                    </label>
                    <label>Jam berangkat
                        <input type="time" name="departure_time" value="{{ old('departure_time', $flight->departure_time) }}" required>
                    </label>
                </div>

                <div class="row row--2">
                    <label>Jam tiba
                        <input type="time" name="arrival_time" value="{{ old('arrival_time', $flight->arrival_time) }}">
                    </label>
                    <label>Harga (IDR)
                        <input type="number" name="price" value="{{ old('price', $flight->price) }}" min="0" required>
                    </label>
                </div>

                <div class="row row--2">
                    <label>Kapasitas kursi
                        <input type="number" name="capacity" value="{{ old('capacity', $flight->capacity) }}" min="1" required>
                    </label>
                    <label>Kursi tersedia
                        <input type="number" name="seats_available" value="{{ old('seats_available', $flight->seats_available) }}" min="0" required>
                    </label>
                </div>

                <label style="display:flex; align-items:center; gap:10px; color:var(--muted);">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flight->is_active)) style="width:auto">
                    Aktif
                </label>

                <div class="split">
                    <button class="btn btn--primary" type="submit">Simpan</button>
                    <a class="btn btn--ghost" href="{{ route('flights.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection

