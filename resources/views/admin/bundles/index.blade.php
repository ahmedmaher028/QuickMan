@extends('layouts.admin')
@section('title', 'Grouped offers')
@section('section', 'Catalog')
@section('heading', 'Grouped offers')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Grouped offers</h2>
            <p>Bundle products with fixed quantities, pricing and optional start/end dates. Customers add the whole group to their cart in one step.</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>Offer</th><th>Price</th><th>Contents</th><th>Window</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($bundles as $bundle)
                            @php $status = $bundle->scheduleStatus(); @endphp
                            <tr>
                                <td>
                                    <div class="adm-row-title">
                                        {{ $bundle->name }}
                                        @if($bundle->is_featured)
                                            <span class="badge badge-amber">Featured</span>
                                        @endif
                                    </div>
                                    <div class="adm-row-sub">
                                        @if($bundle->products->isNotEmpty())
                                            {{ $bundle->products->map(fn ($product) => max(1, (int) $product->pivot->quantity).'× '.$product->name)->implode(', ') }}
                                        @else
                                            {{ $bundle->tagline ?: 'No products attached' }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ format_egp($bundle->price, false) }}</strong>
                                    @if($bundle->compare_at_price)
                                        <div class="adm-row-sub" style="text-decoration: line-through;">{{ format_egp($bundle->compare_at_price, false) }}</div>
                                    @endif
                                </td>
                                <td>
                                    {{ $bundle->products->count() }} products
                                    <div class="adm-row-sub">{{ $bundle->totalUnits() }} units</div>
                                </td>
                                <td>
                                    @if($bundle->starts_at || $bundle->ends_at)
                                        <span class="adm-small">{{ $bundle->starts_at?->format('M j, Y H:i') ?? 'Now' }} → {{ $bundle->ends_at?->format('M j, Y H:i') ?? 'Open' }}</span>
                                    @else
                                        <span class="adm-small adm-muted">Always on</span>
                                    @endif
                                    <div class="adm-row-sub">Sort {{ $bundle->sort_order }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $bundle->scheduleBadgeClass() }}">{{ $bundle->scheduleLabel() }}</span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.bundles.edit', $bundle) }}" class="adm-btn adm-btn-light adm-btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.bundles.toggle', $bundle) }}">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $bundle->is_active ? 'Hide' : 'Show' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.bundles.destroy', $bundle) }}" data-confirm="Delete offer {{ $bundle->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">No grouped offers yet. Create one on the right.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>Create grouped offer</h3>
                    <p>Pick at least two products and set each quantity.</p>
                </div>
            </div>

            @include('admin.bundles._form', ['bundle' => null])
        </section>
    </div>
@endsection
