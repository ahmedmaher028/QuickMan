@extends('layouts.admin')
@section('title', __('admin/banners/edit.title'))
@section('section', __('admin/banners/edit.section'))
@section('heading', __('admin/banners/edit.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ $banner->displayTitle() }}</h2>
            <p>{{ __('admin/banners/edit.subtitle') }}</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $banner->scheduleBadgeClass() }}">{{ $banner->scheduleLabel() }}</span>
            <a href="{{ route('admin.banners.index') }}" class="adm-btn adm-btn-light">{{ __('admin/banners/edit.back') }}</a>
        </div>
    </div>

    <section class="adm-card" style="max-width: 920px;">
        @include('admin.banners._form', ['banner' => $banner])
    </section>
@endsection
