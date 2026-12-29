<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')
            ->where('is_available', true)
            ->latest()
            ->get();

        return view('home', compact('categories', 'products'));
    }
}