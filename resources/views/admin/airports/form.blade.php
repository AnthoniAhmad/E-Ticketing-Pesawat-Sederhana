@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:760px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">{{ $airport->exists ? 'Edit Bandara' : 'Tambah Bandara' }}</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ $airport->exists ? route('airports.update', $airport) : route('airports.store') }}">
                @csrf
                @if($airport->exists) @method('PUT') @endif

                <div class="row row--2">
                    <label>Kode
                        <input data-autofocus name="code" value="{{ old('code', $airport->code) }}" required>
                    </label>
                    <label>Kota
                        <input name="city" value="{{ old('city', $airport->city) }}" required>
                    </label>
                </div>
                <label>Nama
                    <input name="name" value="{{ old('name', $airport->name) }}" required>
                </label>
                <label>Negara
                    <input name="country" value="{{ old('country', $airport->country ?? 'Indonesia') }}" required>
                </label>

                <div class="split">
                    <button class="btn btn--primary" type="submit">Simpan</button>
                    <a class="btn btn--ghost" href="{{ route('airports.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection

