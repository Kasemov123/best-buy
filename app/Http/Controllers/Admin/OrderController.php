<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Order;
use App\Models\State;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['items.product.images', 'user', 'paymentMethod', 'shippingMethod', 'billingState', 'billingCountry', 'shippingState', 'shippingCountry']);
        
        // Get country names if IDs are stored
        if (is_numeric($order->billing_country)) {
            $billingCountry = Country::find($order->billing_country);
            if ($billingCountry) {
                $order->billing_country = $billingCountry->name;
            }
        }
        
        if (is_numeric($order->shipping_country)) {
            $shippingCountry = Country::find($order->shipping_country);
            if ($shippingCountry) {
                $order->shipping_country = $shippingCountry->name;
            }
        }
        
        // Get state names if IDs are stored
        if (is_numeric($order->billing_state)) {
            $billingState = State::find($order->billing_state);
            if ($billingState) {
                $order->billing_state = $billingState->name;
            }
        }
        
        if (is_numeric($order->shipping_state)) {
            $shippingState = State::find($order->shipping_state);
            if ($shippingState) {
                $order->shipping_state = $shippingState->name;
            }
        }
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,failed',
        ]);

        $oldStatus = $order->status;
        $oldPaymentStatus = $order->payment_status;
        
        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ]);

        // Create notification for user if status changed
        if ($order->user_id && ($oldStatus != $request->status || $oldPaymentStatus != $request->payment_status)) {
            $message = 'Your order #' . $order->order_number . ' has been updated. ';
            
            if ($oldStatus != $request->status) {
                $message .= 'Status: ' . ucfirst($oldStatus) . ' → ' . ucfirst($request->status) . '. ';
            }
            
            if ($oldPaymentStatus != $request->payment_status) {
                $message .= 'Payment: ' . ucfirst($oldPaymentStatus) . ' → ' . ucfirst($request->payment_status) . '.';
            }
            
            \App\Models\Notification::createForUser(
                $order->user_id,
                'order_updated',
                $message,
                ['order_id' => $order->id, 'order_number' => $order->order_number],
                route('user.orders.show', $order->order_number)
            );
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}