@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Riwayat Transaksi</h1>
            <span class="badge">User</span>
        </div>
        <div class="card__body">
            <table class="table">
                <thead>
                <tr>
                    <th>Booking</th>
                    <th>Penerbangan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Tiket</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td>
                            <div style="font-weight:900">{{ $b->booking_code }}</div>
                            <div class="muted">{{ $b->created_at->format('Y-m-d H:i') }}</div>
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
                        </td>
                        <td>
                            <span class="badge">{{ $b->ticket?->status ?? '-' }}</span>
                        </td>
                        <td style="white-space:nowrap">
                            <a class="btn btn--primary" href="{{ route('user.bookings.show', $b) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div style="margin-top:12px">
                {{ $bookings->links('vendor.pagination.anthoni') }}
            </div>
        </div>
    </section>
@endsection

