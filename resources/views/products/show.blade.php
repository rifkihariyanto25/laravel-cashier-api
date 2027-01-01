@extends('layouts.app')

@section('title', $product->nama)

@section('content')
<div class="card">
    <div class="card-body">
        @if($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="Foto {{ $product->nama }}" class="img-fluid rounded mb-3" style="max-height: 320px">
        @endif
        <p class="h4">Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
        <p>Stok: {{ $product->stok ?? 'tidak dihitung' }}</p>
        <p style="white-space: pre-line">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
