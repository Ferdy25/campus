<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = collect(range(1,20))->map(function ($i) {
            return [
                'id' => $i,
                'name' => "Product $i",
                'description' => "Description for product $i",
                'price' => rand(10000, 100000)
            ];
        });

        return view('products.list', compact('products'));
    }

    public function create()
    {
        return view('products.form');
    }

    public function store(Request $request)
    {
        return redirect()->route('products');
    }

    public function show($id)
    {
        return "Showing product $id";
    }

    public function edit($id)
    {
        return view('products.form', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('products');
    }
}
