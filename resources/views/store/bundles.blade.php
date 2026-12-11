@extends('layouts.store')
@section('title', 'Chef-Curated Bundles — QuickMan')

@section('content')
    <div style="padding-top:28px;margin-bottom:24px;">
        <span class="badge badge-orange">Save up to 18%</span>
        <h1 style="font-size:34px;font-weight:800;margin-top:8px;">Chef-Curated Bundles &amp; Boxes</h1>
        <p style="color:var(--qm-muted);max-width:620px;margin:6px 0 0;">One-click baskets curated for slow mornings, grill nights, and high-protein work weeks.</p>
    </div>

    <div class="grid-2" style="gap:22px;">
        @foreach($bundles as $bundle)
            <div class="bundle-card">
                <div class="bundle-head" style="background: {{ $bundle->accent_color }};">
                    <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;margin-bottom:8px;">
                        Serves {{ $bundle->servings }}
                        @if($bundle->savings_amount > 0) · Save {{ format_egp($bundle->savings_amount, false) }} @endif
                    </span>
                    <h2 style="font-size:24px;">{{ $bundle->name }}</h2>
                    <p style="margin:6px 0 0;opacity:0.9;">{{ $bundle->tagline }}</p>
                </div>
                <div class="bundle-body">
                    <p style="margin:0;color:var(--qm-ink-soft);font-size:14px;">{{ $bundle->description }}</p>
                    <ul class="bundle-items">
                        @foreach($bundle->products as $item)
                            <li style="display:flex;justify-content:space-between;">
                                <span>{{ $item->pivot->quantity }}× {{ $item->name }}</span>
                                <span style="color:var(--qm-muted);">{{ $item->unit_label }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div style="margin-top:auto;padding-top:12px;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <strong style="font-size:24px;">{{ format_egp($bundle->price, false) }}</strong>
                            @if($bundle->compare_at_price)
                                <span style="text-decoration:line-through;color:var(--qm-muted);margin-left:8px;">{{ format_egp($bundle->compare_at_price, false) }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('cart.add-bundle', $bundle) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">Add Whole Box →</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
