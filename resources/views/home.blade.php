@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
    <h1>Selamat datang distore kami</h1>
    <p class="lead">Temukan barang yang anda inginkan</p>

    <a href="{{ route('products') }}" class="btn btn-lg btn-success mt-3">
        lihat barang
    </a>
</div>
@endsection
