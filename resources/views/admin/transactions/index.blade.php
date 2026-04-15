@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Semua Transaksi</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            <table class="table">
                <thead>
                <tr>
                    <th>Booking</th>
                    <th>User</th>
                    <th>Penerbangan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($bookings as $b)
                    <tr>
                        <td>
                            <div style="font-weight:900">{{ $b->booking_code }}</div>
                            <div class="muted">{{ $b->created_at->format('Y-m-d H:i') }}</div>
                        </td>
                        <td class="muted">
                            {{ $b->user->name }}<br>{{ $b->user->email }}
                        </td>
                        <td class="muted">
                            {{ $b->flight->flight_number }} • {{ $b->flight->airline->name }}
                        </td>
                        <td style="font-weight:900">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge
                                @if($b->payment?->status==='approved') badge--success
                                @elseif($b->payment?->status==='waiting_verification') badge--warning
                                @elseif($b->payment?->status==='rejected') badge--danger
                                @endif
                            ">
                                {{ $b->payment?->status ?? '-' }}
                            </span>
                            <div class="muted" style="margin-top:6px">Proof: {{ $b->payment?->proofs?->count() ?? 0 }}</div>
                        </td>
                        <td style="white-space:nowrap">
                            <a class="btn btn--primary" href="{{ route('admin.transactions.show', $b) }}">Detail</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px">{{ $bookings->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection

