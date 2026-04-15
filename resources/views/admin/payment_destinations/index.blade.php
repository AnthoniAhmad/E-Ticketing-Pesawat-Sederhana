@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Rekening &amp; E-Wallet</h1>
            <a class="btn btn--primary" href="{{ route('payment-destinations.create') }}">Tambah</a>
        </div>
        <div class="card__body">
            <p class="muted" style="margin-top:0">Daftar tujuan transfer yang tampil untuk penumpang saat pembayaran.</p>
            <table class="table">
                <thead>
                <tr>
                    <th>Tipe</th>
                    <th>Nama</th>
                    <th>Atas nama</th>
                    <th>No. rek / ID</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($destinations as $d)
                    <tr>
                        <td><span class="badge">{{ $d->type === 'bank' ? 'Bank' : 'E-Wallet' }}</span></td>
                        <td style="font-weight:800">{{ $d->name }}</td>
                        <td class="muted">{{ $d->account_name }}</td>
                        <td>{{ $d->account_number }}</td>
                        <td style="white-space:nowrap">
                            <a class="btn" href="{{ route('payment-destinations.edit', $d) }}">Edit</a>
                            <form method="post" action="{{ route('payment-destinations.destroy', $d) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px">{{ $destinations->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection
