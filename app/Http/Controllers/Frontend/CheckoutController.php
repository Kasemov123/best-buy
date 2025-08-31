<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use App\Models\State;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $cart = app(CartController::class)->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $countries = Country::all();
        $states = State::all();
        $shippingMethods = ShippingMethod::where('is_active', true)->get();
        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();

        return view('frontend.checkout', compact('cart', 'countries', 'states', 'shippingMethods', 'paymentMethods'));
    }

    /**
     * Get states for a country via AJAX.
     */
    public function getStates(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
        ]);

        $states = State::where('country_id', $request->country_id)->get();

        return response()->json($states);
    }

    /**
     * Process the checkout.
     */
    public function process(Request $request)
    {
        try {
            $request->validate([
                'billing_name' => 'required|string|max:255',
                'billing_email' => 'required|email|max:255',
                'billing_phone' => 'required|numeric|digits_between:10,15',
                'billing_address' => 'required|string|max:255',
                'billing_state_id' => 'required|exists:states,id',
                'billing_country_id' => 'required|exists:countries,id',
                'billing_zipcode' => 'required|string|max:20',
                'shipping_name' => 'required|string|max:255',
                'shipping_email' => 'required|email|max:255',
                'shipping_phone' => 'required|numeric|digits_between:10,15',
                'shipping_address' => 'required|string|max:255',
                'shipping_state_id' => 'required|exists:states,id',
                'shipping_country_id' => 'required|exists:countries,id',
                'shipping_zipcode' => 'required|string|max:20',
                'shipping_method' => 'required|exists:shipping_methods,id',
                'payment_method' => 'required|exists:payment_methods,id',
                'notes' => 'nullable|string',
            ]);

        $cart = app(CartController::class)->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $shippingMethod = ShippingMethod::findOrFail($request->shipping_method);

        // Calculate totals
        $subtotal = $cart->getSubtotal(); //100
        $discount = $cart->getDiscount(); //10
        $shipping = $shippingMethod->price; //5
        $total = $subtotal - $discount + $shipping; //95

        $paymentMethod = \App\Models\PaymentMethod::findOrFail($request->payment_method);

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'user_id' => auth()->id(),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'discount' => $discount,
            'total' => $total,
            'payment_method_id' => $request->payment_method,
            'payment_status' => 'pending',
            'shipping_method_id' => $request->shipping_method,
            'billing_name' => $request->billing_name,
            'billing_email' => $request->billing_email,
            'billing_phone' => $request->billing_phone,
            'billing_address' => $request->billing_address,
            'billing_zipcode' => $request->billing_zipcode,
            'billing_state_id' => $request->billing_state_id,
            'billing_country_id' => $request->billing_country_id,
            'shipping_name' => $request->shipping_name,
            'shipping_email' => $request->shipping_email,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_zipcode' => $request->shipping_zipcode,
            'shipping_state_id' => $request->shipping_state_id,
            'shipping_country_id' => $request->shipping_country_id,
            'notes' => $request->notes,
            'coupon_id' => $cart->coupon_id,
        ]);

        // Create notification for admin
        \App\Models\Notification::createForAdmin(
            'order_placed',
            'New order #' . $order->order_number . ' has been placed by ' . $request->billing_name,
            ['order_id' => $order->id, 'order_number' => $order->order_number],
            route('admin.orders.show', $order->id)
        );

        // Create order items and update product stock
        foreach ($cart->items as $item) {
            // Check if product has enough stock
            $product = $item->product;
            if ($product->stock_quantity < $item->quantity) {
                return redirect()->route('cart.index')->with('error', "Sorry, {$product->name} only has {$product->stock_quantity} items in stock.");
            }

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity,

            ]);

            // Reduce product stock
            if ($product->inventory) {
                $product->inventory->decrement('quantity', $item->quantity);
            }
        }



        // Increment coupon usage if coupon was used
        if ($cart->coupon) {
            $cart->coupon->increment('used_times');
        }
        
        // Clear the cart
        $cart->items()->delete();
        $cart->update(['coupon_id' => null]);

        return redirect()->route('checkout.success', $order->order_number);

        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }

    /**
     * Display the checkout success page.
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if (auth()->check() && $order->user_id !== auth()->id()) {
            abort(403);
            //banned
        }

        return view('frontend.checkout-success', compact('order'));
    }
}
