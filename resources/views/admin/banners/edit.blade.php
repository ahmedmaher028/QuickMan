@extends('layouts.admin')
@section('title', 'Edit Banner')
@section('section', 'Marketing')
@section('heading', 'Edit banner')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ $banner->title }}</h2>
            <p>Update banner copy, image, placement and schedule.</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $banner->scheduleBadgeClass() }}">{{ $banner->scheduleLabel() }}</span>
            <a href="{{ route('admin.banners.index') }}" class="adm-btn adm-btn-light">Back to banners</a>
        </div>
    </div>

    <section class="adm-card" style="max-width: 920px;">
        @include('admin.banners._form', ['banner' => $banner])
    </section>
@endsection
