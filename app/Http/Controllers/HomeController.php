<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount(['products' => function ($query) {
            $query->where('status', 'Aktif');
        }])->orderBy('name')->get();

        $featuredProducts = Product::with('category')
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $latestProducts = Product::with('category')
            ->active()
            ->latest()
            ->take(8)
            ->get();

        return view('customer.home', compact('categories', 'featuredProducts', 'latestProducts'));
    }
}
