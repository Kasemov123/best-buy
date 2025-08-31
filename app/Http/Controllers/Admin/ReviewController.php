<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::with(['product', 'user'])->latest()->paginate(10);
        $pendingCount = ProductReview::where('is_approved', false)->count();
        return view('admin.reviews.index', compact('reviews', 'pendingCount'));
    }

    public function pending()
    {
        $reviews = ProductReview::where('is_approved', false)->with(['product', 'user'])->latest()->paginate(10);
        return view('admin.reviews.pending', compact('reviews'));
    }

    public function approve($id)
    {
        ProductReview::findOrFail($id)->update(['is_approved' => true]);
        return back()->with('success', 'Review approved successfully.');
    }

    public function reject($id)
    {
        ProductReview::findOrFail($id)->delete();
        return back()->with('success', 'Review rejected and deleted.');
    }
}