@extends('layouts.app')

@section('title', 'Produk')

@section('aksi')
<a href="{{ route('products.create') }}" class="tombol utama">Tambah produk</a>
@endsection

@section('content')
@if($products->isEmpty())
    <p>Belum ada produk. Produk yang kamu tambahkan di sini langsung muncul di aplikasi kasir.</p>
@else
    <input type="search" id="cari" aria-label="Cari produk" placeholder="Cari produk">

    <ul class="petak">
        @foreach($products as $product)
        <li class="warna-{{ $product->id % 8 }}">
            <div class="isi">
                <div>
                    <a href="{{ route('products.show', $product) }}" class="nama">{{ $product->nama }}</a>
                    <p>Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
                    @if($product->stok === null)
                        <p>Stok tidak dihitung</p>
                    @else
                        {{-- Batas yang sama dengan aplikasi kasir --}}
                        <p @class(['menipis' => $product->stok <= 5])>Stok {{ $product->stok }}{{ $product->stok <= 5 ? ', menipis' : '' }}</p>
                    @endif
                </div>
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="" loading="lazy" width="80" height="80">
                @endif
            </div>
            <div class="deret">
                <a href="{{ route('products.edit', $product) }}" class="tombol" aria-label="Ubah {{ $product->nama }}">Ubah</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" data-nama="{{ $product->nama }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tombol hapus" aria-label="Hapus {{ $product->nama }}">Hapus</button>
                </form>
            </div>
        </li>
        @endforeach
    </ul>
    <p id="kosong" role="status" hidden>Tidak ada produk dengan nama itu.</p>
@endif
@endsection

@push('scripts')
<script>
    const produk = [...document.querySelectorAll('.petak li')];
    document.getElementById('cari')?.addEventListener('input', (e) => {
        const kata = e.target.value.trim().toLowerCase();
        produk.forEach((li) => li.hidden = !li.querySelector('.nama').textContent.toLowerCase().includes(kata));
        document.getElementById('kosong').hidden = produk.some((li) => !li.hidden);
    });
    document.querySelectorAll('form[data-nama]').forEach((form) => form.addEventListener('submit', (e) => {
        if (!confirm(`Hapus ${form.dataset.nama}? Produk ini juga hilang dari aplikasi kasir.`)) e.preventDefault();
    }));
</script>
@endpush
