@extends('layouts.app')

@section('content')
    <section class="card" style="max-width:620px; margin:0 auto;">
        <div class="card__head">
            <h1 class="title">Register</h1>
            <span class="badge">User / Penumpang</span>
        </div>
        <div class="card__body">
            @if($errors->any())
                <div class="alert alert--danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="form" method="post" action="{{ route('register.submit') }}" autocomplete="on">
                @csrf
                <div class="row row--2">
                    <label>
                        Nama
                        <input data-autofocus type="text" name="name" value="{{ old('name') }}" required>
                    </label>
                    <label>
                        Username
                        <input type="text" name="username" value="{{ old('username') }}" required>
                    </label>
                </div>
                <div class="row row--2">
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                    <label>
                        Nomor Telepon
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                    </label>
                </div>
                <div class="row row--2">
                    <label>
                        Password
                        <div class="field-password">
                            <input class="field-password__input" type="password" name="password" required autocomplete="new-password">
                            <button type="button" class="field-password__toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false">
                                <span data-icon-show aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </span>
                                <span data-icon-hide aria-hidden="true" style="display:none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </span>
                            </button>
                        </div>
                    </label>
                    <label>
                        Konfirmasi Password
                        <div class="field-password">
                            <input class="field-password__input" type="password" name="password_confirmation" required autocomplete="new-password">
                            <button type="button" class="field-password__toggle" data-password-toggle aria-label="Tampilkan password" aria-pressed="false">
                                <span data-icon-show aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </span>
                                <span data-icon-hide aria-hidden="true" style="display:none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </span>
                            </button>
                        </div>
                    </label>
                </div>

                <div class="split">
                    <button class="btn btn--primary" type="submit">Buat Akun</button>
                    <a class="btn btn--ghost" href="{{ route('login') }}">Sudah punya akun?</a>
                </div>
            </form>
        </div>
    </section>
@endsection

