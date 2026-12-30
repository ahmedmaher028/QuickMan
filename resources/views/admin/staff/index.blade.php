@extends('layouts.admin')
@section('title', __('admin/staff/index.title'))
@section('section', __('admin/staff/index.section'))
@section('heading', __('admin/staff/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/staff/index.page_heading') }}</h2>
            <p>{{ __('admin/staff/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>{{ __('admin/staff/index.member') }}</th>
                            <th>{{ __('admin/staff/index.role') }}</th>
                            <th>{{ __('admin/staff/index.deliveries') }}</th>
                            <th>{{ __('admin/staff/index.change_role') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staff as $member)
                            <tr>
                                <td>
                                    <div class="adm-row-title">{{ $member->name }}</div>
                                    <div class="adm-row-sub">{{ $member->email }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $member->role->color() }}">{{ $member->role->label() }}</span>
                                    @if($member->roles->isNotEmpty())
                                        <div class="adm-row-sub">{{ $member->roles->pluck('name')->join(', ') }}</div>
                                    @endif
                                </td>
                                <td>{{ $member->assigned_deliveries_count }}</td>
                                <td>
                                    @if($member->id === auth()->id())
                                        <span class="adm-muted adm-small">{{ __('admin/staff/index.current_account') }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.staff.role', $member) }}" class="adm-inline-form">
                                            @csrf
                                            <select name="role" class="adm-select" style="width: 170px; padding: 5px 8px;" aria-label="{{ __('admin/staff/index.role_aria', ['name' => $member->name]) }}">
                                                @foreach(\App\Enums\UserRole::cases() as $role)
                                                    @continue($role === \App\Enums\UserRole::Customer)
                                                    <option value="{{ $role->value }}" @selected(old('role', $member->role->value) === $role->value)>{{ $role->label() }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/staff/index.save') }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/staff/index.defined_roles') }}</h3>
                    <p>{{ __('admin/staff/index.defined_roles_sub') }}</p>
                </div>
            </div>

            @forelse($roles as $role)
                <div class="adm-list-row">
                    <div class="adm-list-row-main">
                        <div class="adm-row-title">{{ \Illuminate\Support\Facades\Lang::has('admin/staff/index.role_'.$role->slug) ? __('admin/staff/index.role_'.$role->slug) : $role->name }}</div>
                        @if($role->description)
                            <div class="adm-list-row-sub">{{ \Illuminate\Support\Facades\Lang::has('admin/staff/index.role_desc_'.$role->slug) ? __('admin/staff/index.role_desc_'.$role->slug) : $role->description }}</div>
                        @endif
                    </div>
                    <div class="adm-list-row-end">
                        <span class="badge badge-indigo">{{ $role->permissions_count === 1 ? __('admin/staff/index.permission_one', ['count' => $role->permissions_count]) : __('admin/staff/index.permission_many', ['count' => $role->permissions_count]) }}</span>
                    </div>
                </div>
            @empty
                <p class="adm-empty" style="padding: 16px 0;">{{ __('admin/staff/index.no_roles') }}</p>
            @endforelse
        </section>
    </div>
@endsection
