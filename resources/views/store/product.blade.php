@extends('layouts.store')
@section('title', $product->name.' — QuickMan')

@section('content')
    <div style="padding:20px 0 10px;font-size:13.5px;color:var(--qm-muted);">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('categories.show', $product->category) }}">{{ $product->category?->name }}</a> /
        <span style="color:var(--qm-ink);font-weight:600;">{{ $product->name }}</span>
    </div>

    <div class="grid-2" style="gap:28px;align-items:start;">
        <div class="qm-card" style="height:380px;display:grid;place-items:center;font-size:110px;background:linear-gradient(145deg, {{ ($product->category?->color_hex ?? '#FF6B2B').'18' }} 0%, #FAF7F2 100%);position:relative;overflow:hidden;">
            @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">
            @else
                <span>🛍️</span>
            @endif
            @if($product->badge)
                <span class="badge badge-{{ $product->badge->color() }}" style="position:absolute;top:18px;left:18px;">{{ $product->badge->label() }}</span>
            @endif
        </div>

        <div class="qm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:12.5px;font-weight:700;color:var(--qm-teal);text-transform:uppercase;">{{ $product->brand?->name ?? 'QuickMan Select' }} · {{ $product->origin }}</span>
                <span class="badge {{ $product->isInStock() ? 'badge-teal' : 'badge-rose' }}">
                    {{ $product->isInStock() ? ($product->isLowStock() ? "Only {$product->stock_quantity} left" : 'In Stock') : 'Out of Stock' }}
                </span>
            </div>

            <h1 style="font-size:32px;margin:10px 0 8px;">{{ $product->name }}</h1>
            <div style="color:var(--qm-muted);font-size:14px;margin-bottom:16px;">
                {{ $product->unit_label }} · SKU: {{ $product->sku }} · <strong style="color:#D97706;">★ {{ number_format((float) $product->rating_avg, 1) }}</strong> ({{ $product->reviews_count }} reviews)
            </div>

            <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:16px;">
                <span style="font-size:34px;font-weight:800;">{{ format_egp($product->price) }}</span>
                @if($product->compare_at_price)
                    <span style="font-size:18px;color:var(--qm-muted);text-decoration:line-through;">{{ format_egp($product->compare_at_price) }}</span>
                    <span class="badge badge-rose">Save {{ $product->discount_percentage }}%</span>
                @endif
            </div>

            <p style="color:var(--qm-ink-soft);margin:0 0 20px;">{{ $product->description }}</p>

            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}" style="display:flex;gap:10px;align-items:center;margin-bottom:14px;">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control" style="width:90px;">
                    <button type="submit" class="btn btn-primary btn-lg" style="flex:1;">Add to QuickMan Basket</button>
                </form>
            @endif

            @auth
                <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">♡ Save / Toggle Wishlist</button>
                </form>
            @endauth

            @if($product->nutrition_info)
                <div style="margin-top:22px;padding-top:16px;border-top:1px solid var(--qm-border);">
                    <h4 style="font-size:14px;margin-bottom:10px;">Nutrition &amp; Handling</h4>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;font-size:13px;">
                        @foreach($product->nutrition_info as $k => $v)
                            <div style="background:var(--qm-cream);padding:8px 12px;border-radius:10px;">
                                <span style="color:var(--qm-muted);">{{ $k }}:</span> <strong>{{ $v }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Reviews --}}
    <section class="qm-section grid-2" style="align-items:start;">
        <div class="qm-card">
            <h2 style="font-size:21px;margin-bottom:16px;">Customer Reviews ({{ $product->approvedReviews->count() }})</h2>
            @forelse($product->approvedReviews as $review)
                <div style="padding:14px 0;border-bottom:1px solid var(--qm-border);">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong>{{ $review->user?->name ?? 'Shopper' }}</strong>
                        <span style="color:#D97706;font-weight:700;">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    @if($review->title)<div style="font-weight:700;font-size:14px;margin-top:4px;">{{ $review->title }}</div>@endif
                    <p style="margin:4px 0;font-size:13.5px;color:var(--qm-ink-soft);">{{ $review->body }}</p>
                    <div style="font-size:12px;color:var(--qm-muted);">
                        {{ $review->created_at?->diffForHumans() }}
                        @if($review->is_verified_purchase) · <span style="color:var(--qm-teal);font-weight:700;">✓ Verified Order</span>@endif
                    </div>
                </div>
            @empty
                <p style="color:var(--qm-muted);">No reviews yet. Be the first neighbor to rate this item!</p>
            @endforelse
        </div>

        <div class="qm-card">
            <h2 style="font-size:21px;margin-bottom:14px;">Leave a Review</h2>
            @auth
                <form method="POST" action="{{ route('products.reviews.store', $product) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-control">
                            <option value="5">★★★★★ — Exceptional</option>
                            <option value="4">★★★★☆ — Fresh &amp; Good</option>
                            <option value="3">★★★☆☆ — Average</option>
                            <option value="2">★★☆☆☆ — Below expectations</option>
                            <option value="1">★☆☆☆☆ — Poor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Headline</label>
                        <input type="text" name="title" class="form-control" placeholder="Warm, crisp, delivered fast!">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Your Review</label>
                        <textarea name="body" rows="3" required class="form-control" placeholder="Share freshness, packaging, and taste notes..."></textarea>
                        @error('body')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-dark">Post Review</button>
                </form>
            @else
                <p style="color:var(--qm-muted);">Please <a href="{{ route('login') }}" style="color:var(--qm-accent);font-weight:700;">sign in</a> to leave a verified review.</p>
            @endauth
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="qm-section">
            <h2 style="font-size:22px;margin-bottom:16px;">More From {{ $product->category?->name }}</h2>
            <div class="grid-products">
                @foreach($related as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
