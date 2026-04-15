@extends('layouts.app')

@section('content')
    <div class="grid grid--2">
        <section class="card">
            <div class="card__head">
                <h1 class="title">Pesan tiket pesawat dengan cepat.</h1>
                <span class="badge">Sederhana • Lengkap • Aman</span>
            </div>
            <div class="card__body">
                <p class="muted">
                    <strong>Anthoni Maskapai</strong> adalah sistem pemesanan tiket pesawat seperti versi web Traveloka sederhana:
                    cari penerbangan, booking, upload bukti pembayaran, lalu cetak e-ticket setelah disetujui admin.
                </p>
                <div class="hr"></div>
                <div class="split">
                    <a class="btn btn--primary" href="{{ route('user.flights.index') }}">Mulai Cari Penerbangan</a>
                    @guest
                        <a class="btn" href="{{ route('login') }}">Login</a>
                    @else
                        <a class="btn" href="{{ route('user.transactions.index') }}">Lihat Transaksi</a>
                    @endguest
                </div>
            </div>
        </section>

        <aside class="card">
            <div class="card__head">
                <div>
                    <div class="muted">Fitur utama</div>
                    <div style="font-weight:900; font-size:18px; margin-top:4px;">Alur transaksi lengkap</div>
                </div>
            </div>
            <div class="card__body">
                <ol class="muted" style="line-height:1.8; margin:0; padding-left:18px;">
                    <li>Login</li>
                    <li>Cari & pilih penerbangan</li>
                    <li>Isi data penumpang</li>
                    <li>Sistem buat booking + invoice</li>
                    <li>Upload bukti pembayaran</li>
                    <li>Admin verifikasi</li>
                    <li>Tiket aktif & bisa dicetak</li>
                </ol>
            </div>
        </aside>
    </div>
@endsection

