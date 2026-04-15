@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:760px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">{{ $airline->exists ? 'Edit Maskapai' : 'Tambah Maskapai' }}</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ $airline->exists ? route('airlines.update', $airline) : route('airlines.store') }}">
                @csrf
                @if($airline->exists) @method('PUT') @endif

                <div class="row row--2">
                    <label>Kode
                        <input data-autofocus name="code" value="{{ old('code', $airline->code) }}" required>
                    </label>
                    <label>Nama
                        <input name="name" value="{{ old('name', $airline->name) }}" required>
                    </label>
                </div>

                <div class="split">
                    <button class="btn btn--primary" type="submit">Simpan</button>
                    <a class="btn btn--ghost" href="{{ route('airlines.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection

