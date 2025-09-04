<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{

    public function index()
    {
        $reviews = Review::with(['user', 'product'])
            ->latest()
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->status = 'approved';
        $review->save();

        return back()->with('success', 'Đánh giá đã được duyệt.');
    }

    public function hide($id)
    {
        $review = Review::findOrFail($id);
        $review->status = 'hidden';
        $review->save();

        return back()->with('success', 'Đánh giá đã bị ẩn.');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Đánh giá đã bị xoá.');
    }
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:san_pham,product_id',
            'order_id'   => 'required|exists:don_hang,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:500',
            'images.*'   => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('reviews', 'public');
                $images[] = $path;
            }
        }

        Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'order_id'   => $request->order_id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'images'     => $images,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }
}
