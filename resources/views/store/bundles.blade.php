@extends('layouts.store')
@section('title', 'Curated Bundles — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <strong>Bundles</strong>
    </nav>

    <div class="page-head">
        <div>
            <span class="eyebrow">Curated boxes</span>
            <h1>Bundle your week and save</h1>
            <p>Ready-made baskets for breakfast, meal prep and family dinners. Add the whole box to your basket in one click.</p>
        </div>
    </div>

    @if($bundles->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="package" :size="27" /></div>
            <h2>No bundles available yet</h2>
            <p>Browse the market while we put together this week's boxes.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Browse groceries</a>
        </div>
    @else
        <div class="bundle-grid">
            @foreach($bundles as $bundle)
                <x-bundle-card :bundle="$bundle" :show-all="true" />
            @endforeach
        </div>
    @endif
@endsection
