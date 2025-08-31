<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingMethodController extends Controller
{
    /**
     * Display a listing of the shipping methods.
     */
    public function index()
    {
        $shippingMethods = ShippingMethod::all();
        $trashedCount = ShippingMethod::onlyTrashed()->count();
        return view('admin.shipping_methods.index', compact('shippingMethods', 'trashedCount'));
    }

    /**
     * Show the form for creating a new shipping method.
     */
    public function create()
    {
        return view('admin.shipping_methods.create');
    }

    /**
     * Store a newly created shipping method in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);
        
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        ShippingMethod::create($validated);

        return redirect()->route('admin.shipping_methods.index')
            ->with('success', 'Shipping method created successfully.');
    }

    /**
     * Show the form for editing the specified shipping method.
     */
    public function edit(ShippingMethod $shippingMethod)
    {
        return view('admin.shipping_methods.edit', compact('shippingMethod'));
    }

    /**
     * Update the specified shipping method in storage.
     */
    public function update(Request $request, ShippingMethod $shippingMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);
        
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $shippingMethod->update($validated);

        return redirect()->route('admin.shipping_methods.index')
            ->with('success', 'Shipping method updated successfully.');
    }

    /**
     * Remove the specified shipping method from storage.
     */
    public function destroy(ShippingMethod $shippingMethod)
    {
        $shippingMethod->delete();
        return redirect()->route('admin.shipping_methods.index')
            ->with('success', 'Shipping method moved to trash successfully.');
    }

    /**
     * Display trashed shipping methods.
     */
    public function trashed()
    {
        $shippingMethods = ShippingMethod::onlyTrashed()->get();
        return view('admin.shipping_methods.trashed', compact('shippingMethods'));
    }

    /**
     * Restore a trashed shipping method.
     */
    public function restore($id)
    {
        ShippingMethod::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.shipping_methods.trashed')->with('success', 'Shipping method restored successfully.');
    }

    /**
     * Force delete a shipping method.
     */
    public function forceDelete($id)
    {
        ShippingMethod::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.shipping_methods.trashed')->with('success', 'Shipping method permanently deleted.');
    }
}