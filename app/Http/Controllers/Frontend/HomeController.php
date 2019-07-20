<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()
            ->featured()
            ->with('category')
            ->limit(8)
            ->get();

        $latestProducts = Product::active()
            ->with('category')
            ->latest()
            ->limit(12)
            ->get();

        $categories = Category::active()
            ->withCount('products')
            ->get();

        return view('frontend.home', compact('featuredProducts', 'latestProducts', 'categories'));
    }

    public function products(Request $request)
    {
        $query = Product::active()->with('category');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Price filter
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12);
        $categories = Category::active()->get();

        return view('frontend.products.index', compact('products', 'categories'));
    }

    public function productDetail($slug)
    {
        $product = Product::active()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('frontend.products.detail', compact('product', 'relatedProducts'));
    }

    public function category($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        
        $products = Product::active()
            ->byCategory($category->id)
            ->with('category')
            ->paginate(12);

        return view('frontend.category', compact('category', 'products'));
    }
}
