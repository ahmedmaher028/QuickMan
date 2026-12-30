@extends('layouts.admin')
@section('title', __('admin/bundles/edit.title'))
@section('section', __('admin/bundles/edit.section'))
@section('heading', __('admin/bundles/edit.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ $bundle->name }}</h2>
            <p>{{ __('admin/bundles/edit.subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $bundle->scheduleBadgeClass() }}">{{ $bundle->scheduleLabel() }}</span>
            <a href="{{ route('admin.bundles.index') }}" class="adm-btn adm-btn-light">{{ __('admin/bundles/edit.back') }}</a>
        </div>
    </div>

    <section class="adm-card" style="max-width: 920px;">
        @include('admin.bundles._form', ['bundle' => $bundle])
    </section>
@endsection
