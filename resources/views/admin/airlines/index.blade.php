@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Maskapai</h1>
            <a class="btn btn--primary" href="{{ route('airlines.create') }}">Tambah</a>
        </div>
        <div class="card__body">
            <table class="table">
                <thead><tr><th>Kode</th><th>Nama</th><th></th></tr></thead>
                <tbody>
                @foreach($airlines as $a)
                    <tr>
                        <td style="font-weight:900">{{ $a->code }}</td>
                        <td class="muted">{{ $a->name }}</td>
                        <td style="white-space:nowrap">
                            <a class="btn" href="{{ route('airlines.edit', $a) }}">Edit</a>
                            <form method="post" action="{{ route('airlines.destroy', $a) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn--danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px">{{ $airlines->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection

