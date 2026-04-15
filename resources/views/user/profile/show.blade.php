@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:720px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">Profil</h1>
            <span class="badge">User</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            <form class="form" method="post" action="{{ route('user.profile.update') }}">
                @csrf
                <div class="row row--2">
                    <label>
                        Nama
                        <input data-autofocus type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    </label>
                    <label>
                        Username
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                    </label>
                </div>
                <label>
                    Email (tidak bisa diubah)
                    <input type="email" value="{{ $user->email }}" disabled>
                </label>
                <label>
                    Nomor Telepon
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" required>
                </label>
                <div class="split">
                    <button class="btn btn--primary" type="submit">Simpan</button>
                    <a class="btn btn--ghost" href="{{ route('user.transactions.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection

