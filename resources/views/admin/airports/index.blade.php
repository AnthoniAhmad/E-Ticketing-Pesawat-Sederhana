@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Bandara</h1>
            <a class="btn btn--primary" href="{{ route('airports.create') }}">Tambah</a>
        </div>
        <div class="card__body">
            <table class="table">
                <thead><tr><th>Kode</th><th>Nama</th><th>Kota</th><th>Negara</th><th></th></tr></thead>
                <tbody>
                @foreach($airports as $a)
                    <tr>
                        <td style="font-weight:900">{{ $a->code }}</td>
                        <td class="muted">{{ $a->name }}</td>
                        <td class="muted">{{ $a->city }}</td>
                        <td class="muted">{{ $a->country }}</td>
                        <td style="white-space:nowrap">
                            <a class="btn" href="{{ route('airports.edit', $a) }}">Edit</a>
                            <form method="post" action="{{ route('airports.destroy', $a) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px">{{ $airports->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection

