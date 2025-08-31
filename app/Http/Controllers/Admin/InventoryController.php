<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('images');
        
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->orderBy('name')->paginate(15);
        return view('admin.inventory.index', compact('products'));
    }

    /**
     * Update inventory for multiple products.
     */
    public function update(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock_quantity' => 'required|integer|min:0',
        ]);

        foreach ($request->products as $product) {
            $productModel = Product::find($product['id']);
            if ($productModel && $productModel->inventory) {
                $productModel->inventory->update([
                    'quantity' => $product['stock_quantity'],
                ]);
            } else if ($productModel) {
                // Create inventory if it doesn't exist
                $productModel->inventory()->create([
                    'quantity' => $product['stock_quantity'],
                ]);
            }
        }

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory updated successfully.');
    }
}