<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()->with(['user', 'product'])->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleApprove(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', $review->is_approved ? __('flash.admin.review_approved') : __('flash.admin.review_hidden'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', __('flash.admin.review_deleted'));
    }
}
