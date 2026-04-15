@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Kelola User</h1>
            <span class="badge">Admin</span>
        </div>
        <div class="card__body">
            <table class="table">
                <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Active</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <div style="font-weight:900">{{ $u->name }}</div>
                            <div class="muted">{{ $u->email }} • {{ $u->username }}</div>
                        </td>
                        <td>
                            <form method="post" action="{{ route('admin.users.role', $u) }}" class="split" style="justify-content:flex-start">
                                @csrf
                                <select name="role_id">
                                    @foreach($roles as $r)
                                        <option value="{{ $r->id }}" @selected($u->role_id===$r->id)>{{ $r->slug }}</option>
                                    @endforeach
                                </select>
                                <button class="btn" type="submit">Set</button>
                            </form>
                        </td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'badge--success' : 'badge--danger' }}">{{ $u->is_active ? 'yes' : 'no' }}</span>
                        </td>
                        <td style="white-space:nowrap">
                            <form method="post" action="{{ route('admin.users.toggle', $u) }}" style="display:inline">
                                @csrf
                                <button class="btn {{ $u->is_active ? 'btn--danger' : 'btn--primary' }}" type="submit">
                                    {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top:12px">{{ $users->links('vendor.pagination.anthoni') }}</div>
        </div>
    </section>
@endsection

