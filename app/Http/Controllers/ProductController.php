<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function products()
    {
        if (!session()->has('products')) {

            $categories = ['Electronics', 'Fashion', 'Food'];
            $products = [];

            for ($i = 1; $i <= 30; $i++) {
                $products[] = [
                    'id' => $i,
                    'name' => "Product $i",
                    'description' => "Description product $i",
                    'price' => rand(10000, 500000),
                    'category' => $categories[array_rand($categories)],
                ];
            }

            session(['products' => $products]);
        }

        return session('products');
    }

    public function index(Request $request)
    {
        $products = collect($this->products());

        // SEARCH
        if ($request->search) {
            $products = $products->filter(function ($product) use ($request) {
                return str_contains(strtolower($product['name']), strtolower($request->search))
                    || str_contains(strtolower($product['description']), strtolower($request->search));
            });
        }

        // FILTER HARGA
        if ($request->min_price) {
            $products = $products->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $products = $products->where('price', '<=', $request->max_price);
        }

        // SORTING
        if ($request->sort == 'name') {
            $products = $products->sortBy('name');
        }

        if ($request->sort == 'price') {
            $products = $products->sortBy('price');
        }

        return view('products.list', [
            'products' => $products
        ]);
    }

    public function create()
    {
        return view('products.form');
    }

    public function store(Request $request)
    {
        $products = session('products');

        $products[] = [
            'id' => count($products) + 1,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
        ];

        session(['products' => $products]);

        return redirect()->route('products');
    }

    public function show($id)
    {
        $product = collect(session('products'))->firstWhere('id', $id);
        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = collect(session('products'))->firstWhere('id', $id);
        return view('products.form', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $products = session('products');

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['name'] = $request->name;
                $product['description'] = $request->description;
                $product['price'] = $request->price;
                $product['category'] = $request->category;
            }
        }

        session(['products' => $products]);

        return redirect()->route('products');
    }

    public function destroy($id)
    {
        $products = collect(session('products'))
            ->reject(fn ($p) => $p['id'] == $id)
            ->values()
            ->toArray();

        session(['products' => $products]);

        return redirect()->route('products');
    }
}
