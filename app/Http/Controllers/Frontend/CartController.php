<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display the cart page.
     */
    public function index()
    {
        $cart = $this->getCart();
        return view('frontend.cart', compact('cart'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        // Check if product is in stock before validation
        if (!$product->inventory || $product->inventory->quantity <= 0) {
            return redirect()->back()->with('error', 'This product is out of stock.');
        }

        $maxQuantity = $product->inventory ? $product->inventory->quantity : 0;
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:' . $maxQuantity,
        ]);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'This product is not available.');
        }

        $maxQuantity = $product->inventory ? $product->inventory->quantity : 0;
        if ($request->quantity > $maxQuantity) {
            return redirect()->back()->with('error', 'The requested quantity exceeds available stock.');
        }

        $cart = $this->getCart();

        // Check if product already exists in cart
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Check if new total quantity exceeds stock
            $newQuantity = $cartItem->quantity + $request->quantity;
            $maxQuantity = $product->inventory ? $product->inventory->quantity : 0;
            if ($newQuantity > $maxQuantity) {
                return redirect()->back()->with('error', 'Cannot add more of this product. Maximum stock reached.');
            }

            // Update quantity
            $cartItem->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            // Add new item
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->getCurrentPrice(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully.');
    }

    /**
     * Update cart items.
     */
    public function update(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:cart_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        foreach ($request->items as $item) {
            $cartItem = CartItem::findOrFail($item['id']);
            $product = Product::findOrFail($cartItem->product_id);

            // Validate against stock quantity
            $maxQuantity = $product->inventory ? $product->inventory->quantity : 0;
            if ($item['quantity'] > $maxQuantity) {
                return redirect()->back()->with('error', "Cannot update quantity for {$product->name}. Maximum stock is {$maxQuantity}.");
            }

            $cartItem->update([
                'quantity' => $item['quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();
        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    /**
     * Clear the cart.
     */
    public function clear()
    {
        $cart = $this->getCart();
        $cart->items()->delete();

        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully.');
    }

    /**
     * Apply a coupon to the cart.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->code)->where('is_active', true)->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }

        $cart = $this->getCart();
        $cart->update(['coupon_id' => $coupon->id]);

        return back()->with('success', 'Coupon applied successfully!');
    }

    /**
     * Remove a coupon from the cart.
     */
    public function removeCoupon()
    {
        $cart = $this->getCart();
        $cart->update(['coupon_id' => null]);
        $cart->load('coupon');

        return redirect()->route('cart.index')->with('success', 'Coupon removed successfully.');
    }

    /**
     * Get the current cart or create a new one.
     */
    public function getCart()
    {
        if (auth()->check()) {
            // Logged in user
            $cart = Cart::firstOrCreate([
                'user_id' => auth()->id(),
            ]);

            // If user had a session cart, merge it
            if (session()->has('cart_id')) {
                $sessionCart = Cart::where('session_id', session('cart_id'))->first();

                if ($sessionCart) {
                    // Move items from session cart to user cart
                    foreach ($sessionCart->items as $item) {
                        $existingItem = $cart->items()->where('product_id', $item->product_id)->first();

                        if ($existingItem) {
                            $existingItem->update([
                                'quantity' => $existingItem->quantity + $item->quantity,
                            ]);
                        } else {
                            $item->update(['cart_id' => $cart->id]);
                        }
                    }

                    // Delete the session cart
                    $sessionCart->delete();
                    session()->forget('cart_id');
                }
            }
        } else {
            // Guest user
            if (!session()->has('cart_id')) {
                $sessionId = Str::uuid();
                /**
                 * object->
                 * session()
                 */

                session(['cart_id' => $sessionId]);

                $cart = Cart::create([
                    'session_id' => $sessionId,
                ]);
            } else {
                $cart = Cart::firstOrCreate([
                    'session_id' => session('cart_id'),
                ]);
            }
        }

        return $cart->load('items.product', 'coupon');
    }
}
