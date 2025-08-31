<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RefundController extends Controller
{
    /**
     * Show the refund form for an order.
     */
    public function create(Order $order)
    {
        $order->load(['items.product', 'transactions', 'refunds']);
        
        // Check if order can be refunded
        if (!in_array($order->payment_status, ['paid']) || in_array($order->status, ['cancelled', 'refunded'])) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'This order cannot be refunded.');
        }
        
        // Calculate max refundable amount (total - already refunded)
        $refundedAmount = $order->refunds()->where('status', '!=', 'failed')->sum('amount');
        $maxRefundable = $order->total - $refundedAmount;
        
        if ($maxRefundable <= 0) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'This order has already been fully refunded.');
        }
        
        return view('admin.refunds.create', compact('order', 'maxRefundable'));
    }
    
    /**
     * Process a refund for an order.
     */
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $order->total,
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'nullable|array',
            'items.*' => 'exists:order_items,id',
            'restock' => 'nullable|boolean',
        ]);
        
        // Check if order can be refunded
        if (!in_array($order->payment_status, ['paid']) || in_array($order->status, ['cancelled', 'refunded'])) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'This order cannot be refunded.');
        }
        
        // Calculate max refundable amount
        $refundedAmount = $order->refunds()->where('status', '!=', 'failed')->sum('amount');
        $maxRefundable = $order->total - $refundedAmount;
        
        if ($request->amount > $maxRefundable) {
            return redirect()->back()
                ->with('error', 'Refund amount exceeds the maximum refundable amount.')
                ->withInput();
        }
        
        // Get the original payment transaction
        $transaction = $order->transactions()
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->first();
        
        // Create refund record
        $refund = Refund::create([
            'order_id' => $order->id,
            'transaction_id' => $transaction ? $transaction->id : null,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'status' => 'pending',
            'notes' => $request->notes,
            'items' => $request->items,
        ]);
        
        // Create refund transaction
        $refundTransaction = Transaction::create([
            'order_id' => $order->id,
            'payment_method_id' => $transaction ? $transaction->payment_method_id : null,
            'amount' => -$request->amount, // Negative amount for refund
            'status' => 'pending',
            'notes' => 'Refund: ' . $request->reason,
            'transaction_id' => 'REF-' . strtoupper(Str::random(10)),
        ]);
        
        // Update refund with transaction ID
        $refund->update([
            'refund_transaction_id' => $refundTransaction->transaction_id,
        ]);
        
        // Process refund with payment gateway (simplified for now)
        // In a real app, you would integrate with your payment gateway API here
        $refundProcessed = true; // Assume success for now
        
        if ($refundProcessed) {
            // Update refund status
            $refund->update(['status' => 'processed']);
            $refundTransaction->update(['status' => 'success']);
            
            // Update order status if fully refunded
            $totalRefunded = $order->refunds()->where('status', 'processed')->sum('amount');
            if ($totalRefunded >= $order->total) {
                $order->update(['status' => 'refunded']);
            } else {
                $order->update(['status' => 'partially_refunded']);
            }
            
            // Restock items if requested
            if ($request->restock && $request->items) {
                foreach ($request->items as $itemId) {
                    $orderItem = $order->items()->find($itemId);
                    if ($orderItem && $orderItem->product) {
                        // Add back to inventory
                        if ($orderItem->product->inventory) {
                            $orderItem->product->inventory->increment('quantity', $orderItem->quantity);
                        }
                    }
                }
            }
            
            // Create notification for customer
            if ($order->user_id) {
                \App\Models\Notification::createForUser(
                    $order->user_id,
                    'order_refunded',
                    'Your order #' . $order->order_number . ' has been refunded. Amount: $' . number_format($request->amount, 2),
                    ['order_id' => $order->id, 'order_number' => $order->order_number],
                    route('user.orders.show', $order->order_number)
                );
            }
            
            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Refund processed successfully.');
        } else {
            // Update refund status to failed
            $refund->update(['status' => 'failed']);
            $refundTransaction->update(['status' => 'failed']);
            
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Failed to process refund with payment gateway.');
        }
    }
    
    /**
     * Show refund details.
     */
    public function show(Refund $refund)
    {
        $refund->load(['order', 'transaction']);
        return view('admin.refunds.show', compact('refund'));
    }
}