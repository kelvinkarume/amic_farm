<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('type') ?? 'chicken';

        // Map sidebar categories to actual DB type values
        $categoryTypes = [
            'chicken' => ['chick', 'big_chicken', 'egg'], // DB has these types
            'feed' => ['feed'],                            // DB has 'feed'
            'vaccination' => ['vaccine']                   // ✅ fixed to match DB
        ];

        // Default to chicken if unknown
        if (!isset($categoryTypes[$category])) {
            $category = 'chicken';
        }

        // Fetch products matching the mapped types
        $products = Product::whereIn('type', $categoryTypes[$category])->get();

        return view('user.products.index', compact('products', 'category'));
    }
}