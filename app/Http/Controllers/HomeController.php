<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        if ($q = $request->input('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")
                  ->orWhere('origin', 'like', "%$q%")
                  ->orWhere('description', 'like', "%$q%");
            });
        }

        if ($cat = $request->input('category')) {
            $query->where('category', $cat);
        }

        if ($roast = $request->input('roast')) {
            $query->where('roast_level', $roast);
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('id'),
        };

        $products = $query->paginate(9)->withQueryString();

        $categories = [
            'single_origin' => 'Single Origin',
            'blend' => 'Blend',
            'bubuk' => 'Kopi Bubuk',
            'sampler' => 'Paket Sampler',
        ];

        return view('home', compact('products', 'categories', 'q', 'cat', 'roast', 'sort'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->limit(3)->get();

        return view('products.show', compact('product', 'related'));
    }
}
