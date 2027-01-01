@extends('layouts.app')

@section('title', $product->nama)

@section('content')
<div class="rincian warna-{{ $product->id % 8 }}">
    @if($product->image_path)
        <div class="foto"><img src="{{ asset('storage/' . $product->image_path) }}" alt="Foto {{ $product->nama }}"></div>
    @endif
    <p class="harga">Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
    <p>Stok: {{ $product->stok ?? 'tidak dihitung' }}</p>
    <p style="white-space: pre-line">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
    <div class="deret">
        <a href="{{ route('products.edit', $product) }}" class="tombol utama">Ubah</a>
        <a href="{{ route('products.index') }}" class="tombol">Kembali</a>
    </div>
</div>
@endsection
