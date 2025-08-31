<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $sliders = Slider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
            
        $featuredProducts = Product::where('featured', true)
            ->where('is_active', true)
            ->with('images')
            ->latest()
            ->take(8)
            ->get();
            
        $newArrivals = Product::where('is_active', true)
            ->with('images')
            ->latest()
            ->take(8)
            ->get();
            
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->take(6)
            ->get();
            
        return view('frontend.home', compact(
            'sliders',
            'featuredProducts',
            'newArrivals',
            'categories'
        ));
    }
}