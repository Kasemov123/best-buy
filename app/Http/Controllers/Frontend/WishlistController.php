<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Display the wishlist page.
     */
    public function index()
    {
        $userWishlist = Wishlist::firstOrCreate([
            'user_id' => auth()->id()
        ]);
        
        $wishlist = $userWishlist->items()->with('product.images', 'product.inventory')->get();
            
        return view('frontend.wishlist', compact('wishlist'));
    }
    
    /**
     * Add a product to the wishlist.
     */
    public function add($id)
    {
        $product = Product::findOrFail($id);
        
        // Check if product is already in wishlist
        $userWishlist = Wishlist::firstOrCreate([
            'user_id' => auth()->id()
        ]);
        
        $exists = $userWishlist->items()->where('product_id', $product->id)->exists();
            
        if ($exists) {
            return redirect()->back()->with('info', 'Product is already in your wishlist.');
        }
        
        WishlistItem::create([
            'wishlist_id' => $userWishlist->id,
            'product_id' => $product->id,
        ]);
        
        return redirect()->back()->with('success', 'Product added to wishlist successfully.');
    }
    
    /**
     * Remove a product from the wishlist.
     */
    public function remove($id)
    {
        $userWishlist = Wishlist::where('user_id', auth()->id())->first();
        if ($userWishlist) {
            $userWishlist->items()->where('product_id', $id)->delete();
        }
            
        return redirect()->back()->with('success', 'Product removed from wishlist.');
    }
    
    /**
     * Move a product from wishlist to cart.
     */
    public function moveToCart($id)
    {
        $userWishlist = Wishlist::where('user_id', auth()->id())->first();
        $wishlistItem = $userWishlist->items()->where('product_id', $id)->firstOrFail();
            
        // Add to cart
        app(CartController::class)->add(new Request([
            'product_id' => $wishlistItem->product_id,
            'quantity' => 1,
        ]));
        
        // Remove from wishlist
        $wishlistItem->delete();
        
        return redirect()->route('cart.index')->with('success', 'Product moved to cart successfully.');
    }
}