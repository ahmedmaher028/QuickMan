@extends('layouts.admin')
@section('title', 'Reviews')
@section('section', 'Customers')
@section('heading', 'Reviews moderation')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Product reviews</h2>
            <p>{{ $reviews->total() }} reviews submitted. Only approved reviews appear on the storefront.</p>
        </div>
    </div>

    <div class="adm-card adm-card-flush">
        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                @if($review->product)
                                    <a href="{{ route('admin.products.edit', $review->product) }}" class="adm-row-title">{{ $review->product->name }}</a>
                                @else
                                    <span class="adm-muted">Deleted product</span>
                                @endif
                            </td>
                            <td>{{ $review->user?->name ?? 'Deleted customer' }}</td>
                            <td>
                                <span class="adm-stars" aria-label="{{ $review->rating }} out of 5">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}</span>
                                <div class="adm-row-sub">{{ $review->rating }} / 5</div>
                            </td>
                            <td style="max-width: 340px;">
                                @if($review->title)
                                    <div class="adm-row-title">{{ $review->title }}</div>
                                @endif
                                <div class="adm-row-sub" style="white-space: normal;">{{ $review->body }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $review->is_approved ? 'teal' : 'amber' }}">
                                    {{ $review->is_approved ? 'Approved' : 'Pending' }}
                                </span>
                            </td>
                            <td class="adm-muted adm-small adm-nowrap">{{ $review->created_at?->format('M j, Y') }}</td>
                            <td>
                                <div class="adm-table-actions">
                                    <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">
                                            {{ $review->is_approved ? 'Hide' : 'Approve' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Delete this review permanently?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="adm-empty">No reviews submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $reviews->links() }}
@endsection
