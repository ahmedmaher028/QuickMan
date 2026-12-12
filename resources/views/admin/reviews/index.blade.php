@extends('layouts.admin')
@section('title', 'Reviews Moderation')
@section('heading', 'Customer Reviews Moderation')

@section('content')
    <div class="adm-card adm-table-wrap">
        <table class="adm-table">
            <thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($reviews as $review)
                    <tr>
                        <td><strong>{{ $review->product?->name }}</strong></td>
                        <td>{{ $review->user?->name }}</td>
                        <td style="color:#D97706;">{{ str_repeat('★', $review->rating) }}</td>
                        <td style="max-width:340px;"><strong>{{ $review->title }}</strong><div style="font-size:12.5px;color:#64748B;">{{ $review->body }}</div></td>
                        <td><span class="badge badge-{{ $review->is_approved ? 'teal' : 'amber' }}">{{ $review->is_approved ? 'Approved' : 'Pending' }}</span></td>
                        <td style="display:flex;gap:6px;">
                            <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">@csrf<button class="adm-btn adm-btn-light adm-btn-sm">{{ $review->is_approved ? 'Hide' : 'Approve' }}</button></form>
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">@csrf @method('DELETE')<button class="adm-btn adm-btn-danger adm-btn-sm">Del</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $reviews->links() }}
@endsection
