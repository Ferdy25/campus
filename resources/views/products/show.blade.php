@extends('layouts.app')

@section('content')
<h1>{{ $product['name'] }}</h1>

<p>{{ $product['description'] }}</p>
<p><strong>Price:</strong> {{ $product['price'] }}</p>

<a href="{{ route('products') }}" class="btn btn-secondary">Back</a>
@endsection
