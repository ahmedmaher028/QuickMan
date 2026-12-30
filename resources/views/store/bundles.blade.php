@extends('layouts.store')
@section('title', __('store/bundles.title'))

@section('content')
    <nav class="breadcrumbs" aria-label="{{ __('store/bundles.breadcrumb_aria') }}">
        <a href="{{ route('home') }}">{{ __('store/bundles.home') }}</a>
        <span class="sep">/</span>
        <strong>{{ __('store/bundles.offers') }}</strong>
    </nav>

    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('store/bundles.eyebrow') }}</span>
            <h1>{{ __('store/bundles.heading') }}</h1>
            <p>{{ __('store/bundles.intro') }}</p>
        </div>
    </div>

    <x-ad-banner :banner="$offerBanner" />

    @if($bundles->isEmpty())
        <div class="panel empty-state">
            <div class="empty-icon"><x-icon name="package" :size="27" /></div>
            <h2>{{ __('store/bundles.empty_title') }}</h2>
            <p>{{ __('store/bundles.empty_text') }}</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">{{ __('store/bundles.browse_groceries') }}</a>
        </div>
    @else
        <div class="bundle-grid">
            @foreach($bundles as $bundle)
                <x-bundle-card :bundle="$bundle" :show-all="true" />
            @endforeach
        </div>
    @endif
@endsection
