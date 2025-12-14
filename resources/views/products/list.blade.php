@extends('layouts.app')

@section('content')

<h2 class="mb-3">Products List</h2>

<a href="{{ route('products.create') }}" class="btn btn-success mb-3">
    Add new product
</a>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="Search name or description">
    </div>

    <div class="col-md-2">
        <input type="number" name="min_price" value="{{ request('min_price') }}"
               class="form-control" placeholder="Min price">
    </div>

    <div class="col-md-2">
        <input type="number" name="max_price" value="{{ request('max_price') }}"
               class="form-control" placeholder="Max price">
    </div>

    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="">Sort by</option>
            <option value="name" {{ request('sort')=='name'?'selected':'' }}>Name</option>
            <option value="price" {{ request('sort')=='price'?'selected':'' }}>Price</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Apply</button>
    </div>
</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Price</th>
            <th width="220">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $index => $product)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $product['name'] }}</td>
            <td>{{ $product['category'] }}</td>
            <td>{{ $product['description'] }}</td>
            <td>Rp {{ number_format($product['price']) }}</td>
            <td>
                <a href="{{ route('products.show', $product['id']) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('products.edit', $product['id']) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('products.destroy', $product['id']) }}"
                      method="POST" style="display:inline">
                    @csrf
                    <button onclick="return confirm('Yakin hapus?')"
                            class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
