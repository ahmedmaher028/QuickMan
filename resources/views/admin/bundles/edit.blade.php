@extends('layouts.admin')
@section('title', 'Edit grouped offer')
@section('section', 'Catalog')
@section('heading', 'Edit grouped offer')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ $bundle->name }}</h2>
            <p>Update grouped products, quantities, pricing and schedule.</p>
        </div>
        <div class="adm-toolbar">
            <span class="badge badge-{{ $bundle->scheduleBadgeClass() }}">{{ $bundle->scheduleLabel() }}</span>
            <a href="{{ route('admin.bundles.index') }}" class="adm-btn adm-btn-light">Back to offers</a>
        </div>
    </div>

    <section class="adm-card" style="max-width: 920px;">
        @include('admin.bundles._form', ['bundle' => $bundle])
    </section>
@endsection
