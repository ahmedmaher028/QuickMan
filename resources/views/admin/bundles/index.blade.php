@extends('layouts.admin')
@section('title', __('admin/bundles/index.title'))
@section('section', __('admin/bundles/index.section'))
@section('heading', __('admin/bundles/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/bundles/index.page_heading') }}</h2>
            <p>{{ __('admin/bundles/index.subtitle') }}</p>
        </div>
    </div>

    <div class="adm-grid-main">
        <section class="adm-card adm-card-flush">
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr><th>{{ __('admin/bundles/index.offer') }}</th><th>{{ __('admin/bundles/index.price') }}</th><th>{{ __('admin/bundles/index.contents') }}</th><th>{{ __('admin/bundles/index.window') }}</th><th>{{ __('admin/bundles/index.status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($bundles as $bundle)
                            @php $status = $bundle->scheduleStatus(); @endphp
                            <tr>
                                <td>
                                    <div class="adm-row-title">
                                        {{ $bundle->name }}
                                        @if($bundle->is_featured)
                                            <span class="badge badge-amber">{{ __('admin/bundles/index.featured') }}</span>
                                        @endif
                                    </div>
                                    <div class="adm-row-sub">
                                        @if($bundle->products->isNotEmpty())
                                            {{ $bundle->products->map(fn ($product) => max(1, (int) $product->pivot->quantity).'× '.$product->displayName())->implode(', ') }}
                                        @else
                                            {{ $bundle->displayTagline() ?: __('admin/bundles/index.no_products_attached') }}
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
                                    {{ __('admin/bundles/index.products_count', ['count' => $bundle->products->count()]) }}
                                    <div class="adm-row-sub">{{ __('admin/bundles/index.units_count', ['count' => $bundle->totalUnits()]) }}</div>
                                </td>
                                <td>
                                    @if($bundle->starts_at || $bundle->ends_at)
                                        <span class="adm-small">{{ $bundle->starts_at?->translatedFormat('M j, Y H:i') ?? __('admin/bundles/index.now') }} → {{ $bundle->ends_at?->translatedFormat('M j, Y H:i') ?? __('admin/bundles/index.open') }}</span>
                                    @else
                                        <span class="adm-small adm-muted">{{ __('admin/bundles/index.always_on') }}</span>
                                    @endif
                                    <div class="adm-row-sub">{{ __('admin/bundles/index.sort', ['order' => $bundle->sort_order]) }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $bundle->scheduleBadgeClass() }}">{{ $bundle->scheduleLabel() }}</span>
                                </td>
                                <td>
                                    <div class="adm-table-actions">
                                        <a href="{{ route('admin.bundles.edit', $bundle) }}" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/bundles/index.edit') }}</a>
                                        <form method="POST" action="{{ route('admin.bundles.toggle', $bundle) }}">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ $bundle->is_active ? __('admin/bundles/index.hide') : __('admin/bundles/index.show') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.bundles.destroy', $bundle) }}" data-confirm="{{ __('admin/bundles/index.delete_confirm', ['name' => $bundle->name]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/bundles/index.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="adm-empty">{{ __('admin/bundles/index.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="adm-card">
            <div class="adm-card-head">
                <div>
                    <h3>{{ __('admin/bundles/index.create_title') }}</h3>
                    <p>{{ __('admin/bundles/index.create_sub') }}</p>
                </div>
            </div>

            @include('admin.bundles._form', ['bundle' => null])
        </section>
    </div>
@endsection
