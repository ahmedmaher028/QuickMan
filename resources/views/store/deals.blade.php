@extends('layouts.store')
@section('title', 'QuickDrops Flash Deals — QuickMan')

@section('content')
    <section class="qm-hero" style="background:linear-gradient(125deg,#7C2D12 0%,#EA580C 60%,#FFB020 140%);padding:36px 40px;">
        <div>
            <span class="qm-hero-badge">🔥 LIVE FLASH DROPS</span>
            <h1 style="font-size:38px;">Fresh markdowns before they sell out.</h1>
            <p>Hand-picked deals across bakery, specialty coffee, produce, and chef-crafted meals.</p>
        </div>
        <div class="qm-hero-card" style="text-align:center;">
            <div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;opacity:0.85;">Next Batch Refresh</div>
            <div class="num" data-countdown="{{ now()->addHours(11)->toIso8601String() }}">10h 59m 59s</div>
        </div>
    </section>

    @if($flashDeals->isNotEmpty())
        <section class="qm-section">
            <div class="qm-section-head">
                <div><h2>Featured QuickDrops</h2><p>Limited stock at flash prices.</p></div>
            </div>
            <div class="grid-products">
                @foreach($flashDeals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="qm-section">
        <div class="qm-section-head">
            <div><h2>All On-Sale Essentials</h2><p>Save every day on neighborhood favorites.</p></div>
        </div>
        <div class="grid-products">
            @foreach($onSaleProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        {{ $onSaleProducts->links() }}
    </section>
@endsection
