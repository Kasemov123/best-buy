<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['categories', 'images'])->latest()->paginate(10);
        $trashedCount = Product::onlyTrashed()->count();
        return view('admin.products.index', compact('products', 'trashedCount'));
    }

    /**
     * Display trashed products.
     */
    public function trashed()
    {
        $products = Product::onlyTrashed()->with('categories')->latest()->paginate(10);
        return view('admin.products.trashed', compact('products'));
    }

    /**
     * Restore a trashed product.
     */
    public function restore($id)
    {
        Product::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.products.trashed')->with('success', 'Product restored successfully.');
    }

    /**
     * Force delete a product.
     */
    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $product->images()->delete();
        $product->categories()->detach();
        $product->forceDelete();
        return redirect()->route('admin.products.trashed')->with('success', 'Product permanently deleted.');
    }

    /**
     * Delete a product image.
     */
    public function deleteImage($id)
    {
        $image = \App\Models\ProductImage::findOrFail($id);
        Storage::disk('public')->delete($image->image);

        // If this was the primary image, make the next image primary
        if ($image->is_primary) {
            $nextImage = $image->product->images()->where('id', '!=', $id)->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        $image->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = \App\Models\Tag::all();
        return view('admin.products.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,slug',
            'slug' => 'unique:products,slug',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $slug = Str::slug($request->name);

        // Check if slug already exists (case-insensitive validation)
        if (Product::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'A product with this name already exists.'])->withInput();
        }

        $product = new Product();
        $product->name = $request->name;
        $product->slug = $slug;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->sale_price = $request->sale_price;
        $product->sku = 'SKU-' . strtoupper(Str::random(8));
        $product->is_active = $request->has('active') ? 1 : 0;
        $product->featured = $request->has('featured') ? 1 : 0;

        $product->save();

        // Handle multiple images upload
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Attach category and tags
        $product->categories()->attach($request->category_id);
        if ($request->has('tags')) {
            $product->tags()->attach($request->tags);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['categories', 'images']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $tags = \App\Models\Tag::all();
        $product->load(['categories', 'images', 'tags']);
        return view('admin.products.edit', compact('product', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'slug' => 'unique:products,slug,' . $product->id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $slug = Str::slug($request->name);

        // Check if slug already exists (case-insensitive validation)
        if (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            return back()->withErrors(['name' => 'A product with this name already exists.'])->withInput();
        }

        $product->name = $request->name;
        $product->slug = $slug;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->sale_price = $request->sale_price;
        $product->is_active = $request->has('active') ? 1 : 0;
        $product->featured = $request->has('featured') ? 1 : 0;

        $product->save();

        // Handle new images upload first
        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    // 0 = '0'
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index + 1,
                ]);
            }
        }

        // Handle primary image change
        if ($request->filled('primary_image')) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->where('id', $request->primary_image)->update(['is_primary' => true]);
            $product->load('images'); // Refresh the images relationship
        }

        // Sync category and tags
        $product->categories()->sync([$request->category_id]);
        $product->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Product moved to trash successfully.');
    }
}
