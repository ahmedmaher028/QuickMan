@extends('layouts.admin')
@section('title', 'Staff, Riders & RBAC')
@section('heading', 'Staff, Riders & RBAC Matrix')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Member</th><th>Email</th><th>Role</th><th>Deliveries</th><th>Change Role</th></tr></thead>
                <tbody>
                    @foreach($staff as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td>{{ $member->email }}</td>
                            <td><span class="badge badge-{{ $member->role->color() }}">{{ $member->role->label() }}</span></td>
                            <td>{{ $member->assigned_deliveries_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.staff.role', $member) }}" style="display:flex;gap:6px;">
                                    @csrf
                                    <select name="role" class="adm-select" style="width:150px;padding:5px 8px;">
                                        @foreach(\App\Enums\UserRole::cases() as $role)
                                            <option value="{{ $role->value }}" @selected($member->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button class="adm-btn adm-btn-light adm-btn-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:12px;">Defined Roles</h3>
            @foreach($roles as $role)
                <div style="padding:10px 0;border-bottom:1px solid #F1F5F9;">
                    <strong>{{ $role->name }}</strong>
                    <span class="badge badge-indigo" style="float:right;">{{ $role->permissions_count }} perms</span>
                    <div style="font-size:12px;color:#64748B;">{{ $role->description }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
