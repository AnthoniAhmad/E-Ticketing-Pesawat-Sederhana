@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:760px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">{{ $destination->exists ? 'Edit tujuan pembayaran' : 'Tambah tujuan pembayaran' }}</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ $destination->exists ? route('payment-destinations.update', $destination) : route('payment-destinations.store') }}">
                @csrf
                @if($destination->exists) @method('PUT') @endif

                <label>
                    Tipe
                    <select name="type" data-autofocus required>
                        <option value="bank" @selected(old('type', $destination->type) === 'bank')>Transfer bank</option>
                        <option value="ewallet" @selected(old('type', $destination->type) === 'ewallet')>E-Wallet</option>
                    </select>
                </label>
                <label>
                    Nama tampilan (mis. BCA, GoPay)
                    <input name="name" value="{{ old('name', $destination->name) }}" required>
                </label>
                <div class="row row--2">
                    <label>
                        Atas nama
                        <input name="account_name" value="{{ old('account_name', $destination->account_name) }}" required>
                    </label>
                    <label>
                        Nomor rekening / ID
                        <input name="account_number" value="{{ old('account_number', $destination->account_number) }}" required>
                    </label>
                </div>
                <div class="row row--2">
                    <label>
                        Urutan tampil
                        <input type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $destination->sort_order ?? 0) }}">
                    </label>
                    <label style="display:flex; align-items:flex-end; gap:8px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active ?? true))>
                        <span style="margin:0">Aktif</span>
                    </label>
                </div>

                <div class="split">
                    <button class="btn btn--primary" type="submit">Simpan</button>
                    <a class="btn btn--ghost" href="{{ route('payment-destinations.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection
