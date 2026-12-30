<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['products' => function ($query) {
            $query->where('status', 'Aktif');
        }])->orderBy('name')->get();

        $query = Product::with('category')->active();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(9)->withQueryString();
        $activeCategory = $categoryId ? $categories->firstWhere('id', (int) $categoryId) : null;

        return view('customer.catalog', compact('products', 'categories', 'activeCategory', 'search', 'sort'));
    }

    public function show(Product $product): View
    {
        if ($product->status !== 'Aktif') {
            abort(404, 'Produk tidak tersedia.');
        }

        $product->load('category');

        $relatedProducts = Product::with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('customer.product-detail', compact('product', 'relatedProducts'));
    }
}
