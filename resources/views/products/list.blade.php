<x-layouts.app>
    <h2 class="mb-3">Product List</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
        Add new product
    </a>

    @foreach($products as $p)
        <x-card>
            <h5>{{ $p['name'] }}</h5>
            <p>{{ $p['description'] }}</p>
            <p>Rp {{ number_format($p['price']) }}</p>

            <a href="{{ route('products.show', $p['id']) }}" class="btn btn-sm btn-info">Detail</a>
            <a href="{{ route('products.edit', $p['id']) }}" class="btn btn-sm btn-warning">Edit</a>
        </x-card>
    @endforeach
</x-layouts.app>
