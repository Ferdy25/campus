@extends('layouts.app')

@section('content')

<h2>{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h2>

<form method="POST"
      action="{{ isset($product) ? route('products.update',$product['id']) : route('products.store') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ $product['name'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $product['description'] ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control"
               value="{{ $product['price'] ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category" class="form-select">
            @foreach (['Electronics','Fashion','Food'] as $cat)
                <option value="{{ $cat }}"
                    {{ ($product['category'] ?? '') == $cat ? 'selected' : '' }}>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Submit</button>
</form>

@endsection
