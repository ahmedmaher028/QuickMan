@extends('layouts.admin')
@section('title', __('admin/reviews/index.title'))
@section('section', __('admin/reviews/index.section'))
@section('heading', __('admin/reviews/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/reviews/index.page_heading') }}</h2>
            <p>{{ __('admin/reviews/index.subtitle', ['count' => $reviews->total()]) }}</p>
        </div>
    </div>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>{{ __('admin/reviews/index.product') }}</th>
                        <th>{{ __('admin/reviews/index.customer') }}</th>
                        <th>{{ __('admin/reviews/index.rating') }}</th>
                        <th>{{ __('admin/reviews/index.review') }}</th>
                        <th>{{ __('admin/reviews/index.status') }}</th>
                        <th>{{ __('admin/reviews/index.submitted') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                @if($review->product)
                                    <a href="{{ route('admin.products.edit', $review->product) }}" class="adm-row-title">{{ $review->product->displayName() }}</a>
                                @else
                                    <span class="adm-muted">{{ __('admin/reviews/index.deleted_product') }}</span>
                                @endif
                            </td>
                            <td>{{ $review->user?->name ?? __('admin/reviews/index.deleted_customer') }}</td>
                            <td>
                                <span class="adm-stars" aria-label="{{ __('admin/reviews/index.rating_aria', ['rating' => $review->rating]) }}">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}</span>
                                <div class="adm-row-sub">{{ __('admin/reviews/index.rating_value', ['rating' => $review->rating]) }}</div>
                            </td>
                            <td style="max-width: 340px;">
                                @if($review->title)
                                    <div class="adm-row-title">{{ $review->title }}</div>
                                @endif
                                <div class="adm-row-sub" style="white-space: normal;">{{ $review->body }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $review->is_approved ? 'teal' : 'amber' }}">
                                    {{ $review->is_approved ? __('admin/reviews/index.approved') : __('admin/reviews/index.pending') }}
                                </span>
                            </td>
                            <td class="adm-muted adm-small adm-nowrap">{{ $review->created_at?->translatedFormat('M j, Y') }}</td>
                            <td>
                                <div class="adm-table-actions">
                                    <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">
                                            {{ $review->is_approved ? __('admin/reviews/index.hide') : __('admin/reviews/index.approve') }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="{{ __('admin/reviews/index.delete_confirm') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/reviews/index.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="adm-empty">{{ __('admin/reviews/index.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $reviews->links() }}
@endsection
