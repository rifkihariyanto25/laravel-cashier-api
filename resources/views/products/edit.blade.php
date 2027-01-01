@extends('layouts.app')

@section('title', 'Ubah produk')

@section('content')
<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="formulir">
    @method('PUT')
    @include('products._form')
</form>
@endsection
