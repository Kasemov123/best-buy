<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the payment methods.
     */
    public function index()
    {
        $paymentMethods = PaymentMethod::all();
        $trashedCount = PaymentMethod::onlyTrashed()->count();
        return view('admin.payment_methods.index', compact('paymentMethods', 'trashedCount'));
    }

    /**
     * Show the form for creating a new payment method.
     */
    public function create()
    {
        return view('admin.payment_methods.create');
    }

    /**
     * Store a newly created payment method in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payment_methods',
            'description' => 'nullable|string',
        ]);
        
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        PaymentMethod::create($validated);

        return redirect()->route('admin.payment_methods.index')
            ->with('success', 'Payment method created successfully.');
    }

    /**
     * Show the form for editing the specified payment method.
     */
    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment_methods.edit', compact('paymentMethod'));
    }

    /**
     * Update the specified payment method in storage.
     */
    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payment_methods,code,' . $paymentMethod->id,
            'description' => 'nullable|string',
        ]);
        
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $paymentMethod->update($validated);

        return redirect()->route('admin.payment_methods.index')
            ->with('success', 'Payment method updated successfully.');
    }

    /**
     * Remove the specified payment method from storage.
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();
        return redirect()->route('admin.payment_methods.index')
            ->with('success', 'Payment method moved to trash successfully.');
    }

    /**
     * Display trashed payment methods.
     */
    public function trashed()
    {
        $paymentMethods = PaymentMethod::onlyTrashed()->get();
        return view('admin.payment_methods.trashed', compact('paymentMethods'));
    }

    /**
     * Restore a trashed payment method.
     */
    public function restore($id)
    {
        PaymentMethod::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.payment_methods.trashed')->with('success', 'Payment method restored successfully.');
    }

    /**
     * Force delete a payment method.
     */
    public function forceDelete($id)
    {
        PaymentMethod::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.payment_methods.trashed')->with('success', 'Payment method permanently deleted.');
    }
}