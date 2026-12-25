<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::where('is_available', true);

        // Filter by Category
        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Sort
        if ($request->has('sort')) {
            if ($request->sort === 'price_low') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_high') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(20)->withQueryString();

        return view('customer.shop', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_available', true)
            ->with(['category', 'reviews' => fn ($q) => $q->latest('updated_at'), 'reviews.user'])
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('customer.detail', compact('product', 'relatedProducts'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ], [
            'rating.*' => 'Pilih nilai dari 1 sampai 5.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.'
        ]);

        $product = Product::findOrFail($id);

        if (!$product->canBeReviewedBy(auth()->user())) {
            return back()->withFragment('ulasan')->with('error', 'Ulasan hanya bisa ditulis setelah pesanan Anda untuk produk ini selesai.');
        }

        // Check if user has already reviewed
        $existingReview = Review::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($existingReview) {
            $existingReview->update([
                'rating' => $request->rating,
                'comment' => $request->comment
            ]);
            $msg = 'Ulasan Anda telah diperbarui!';
        } else {
            Review::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'rating' => $request->rating,
                'comment' => $request->comment
            ]);
            $msg = 'Terima kasih atas ulasan Anda!';
        }

        return back()->withFragment('ulasan')->with('success', $msg);
    }
}
