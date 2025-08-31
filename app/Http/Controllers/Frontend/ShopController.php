<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display the shop page.
     */
    public function index(Request $request)
    {
        $request->validate([
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
        ]);
        
        $query = Product::where('is_active', true);
        
        // Search by product name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Filter by category
        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            
            // Get all child category IDs
            $categoryIds = [$category->id];
            $childCategories = Category::where('parent_id', $category->id)->get();
            
            foreach ($childCategories as $child) {
                $categoryIds[] = $child->id;
                // Get grandchildren if any
                $grandChildren = Category::where('parent_id', $child->id)->pluck('id')->toArray();
                if (!empty($grandChildren)) {
                    $categoryIds = array_merge($categoryIds, $grandChildren);
                }
            }
            
            $query->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('categories.id', $categoryIds);
            });
        }
        
        // Filter by price (considering both regular and sale price)
        if ($request->has('min_price') && $request->has('max_price')) {
            $minPrice = $request->min_price;
            $maxPrice = $request->max_price;
            
            $query->where(function($q) use ($minPrice, $maxPrice) {
                // Products with sale price in range
                $q->whereNotNull('sale_price')
                  ->whereBetween('sale_price', [$minPrice, $maxPrice]);
                  
                // OR products with regular price in range (when no sale price)
                $q->orWhere(function($subQ) use ($minPrice, $maxPrice) {
                    $subQ->whereNull('sale_price')
                         ->whereBetween('price', [$minPrice, $maxPrice]);
                });
                
                // OR products with regular price in range (regardless of sale price)
                // This ensures we don't miss products that might be filtered incorrectly
                $q->orWhereBetween('price', [$minPrice, $maxPrice]);
            });
        }
        
        // Sort products
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        $products = $query->with('images')->paginate(12);
        $categories = Category::where('is_active', true)->get();
        
        return view('frontend.shop', compact('products', 'categories'));
    }
    
    /**
     * Display the product details page.
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['categories', 'images', 'reviews' => function($query) {
                $query->where('is_approved', true)->with('user');
            }])
            ->firstOrFail();
            
        $relatedProducts = Product::where('id', '!=', $product->id)
            ->whereHas('categories', function ($query) use ($product) {
                $query->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->where('is_active', true)
            ->with('images')
            ->take(4)
            ->get();
            
        return view('frontend.product', compact('product', 'relatedProducts'));
    }
    
    /**
     * Store a product review.
     */
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'title' => 'nullable|string|max:255',
        ]);
        
        $product = Product::findOrFail($id);
        
        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'review' => $request->review,
            'rating' => $request->rating,
            'is_approved' => false,
        ]);
        
        return redirect()->back()->with('success', 'Review submitted successfully and awaiting approval.');
    }
}