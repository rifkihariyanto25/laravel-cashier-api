@extends('layouts.app')

@section('title', 'Tambah produk')

@section('content')
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="formulir">
    @include('products._form', ['product' => new App\Models\Product])
</form>
@endsection
