@extends('layouts.store')
@section('title', 'Grouped Offers — QuickMan')

@section('content')
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <strong>Offers</strong>
    </nav>

    <div class="page-head">
        <div>
            <span class="eyebrow">Grouped offers</span>
            <h1>Curated bundles, one tap to cart</h1>
            <p>Fixed-quantity boxes for breakfast, meal prep and family dinners. Each offer lists exactly what it includes, and adds the full group to your cart together.</p>
        </div>
    </div>

    <x-ad-banner :banner="$offerBanner" />

    @if($bundles->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="package" :size="27" /></div>
            <h2>No offers available right now</h2>
            <p>Browse the market while we put together the next group of offers.</p>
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
