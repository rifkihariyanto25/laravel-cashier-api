@csrf

@php($salah = fn ($kolom) => $errors->has($kolom) ? 'aria-invalid=true' : '')

<div>
    <label for="nama">Nama produk</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $product->nama) }}" aria-describedby="nama-salah" {{ $salah('nama') }}>
    @error('nama')<p class="salah" id="nama-salah">{{ $message }}</p>@enderror
</div>

<div>
    <label for="harga">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" step="any" value="{{ old('harga', $product->harga) }}" aria-describedby="harga-salah" {{ $salah('harga') }}>
    @error('harga')<p class="salah" id="harga-salah">{{ $message }}</p>@enderror
</div>

<div>
    <label for="stok">Stok</label>
    <input type="number" id="stok" name="stok" value="{{ old('stok', $product->stok) }}" aria-describedby="stok-bantuan stok-salah" {{ $salah('stok') }}>
    @if($product->exists)
        <input type="hidden" name="stok_awal" value="{{ old('stok_awal', $product->stok) }}">
    @endif
    <p class="bantuan" id="stok-bantuan">Kosongkan bila stoknya tidak perlu dihitung.</p>
    @error('stok')<p class="salah" id="stok-salah">{{ $message }}</p>@enderror
</div>

<div>
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" aria-describedby="deskripsi-salah" {{ $salah('deskripsi') }}>{{ old('deskripsi', $product->deskripsi) }}</textarea>
    @error('deskripsi')<p class="salah" id="deskripsi-salah">{{ $message }}</p>@enderror
</div>

<div>
    <label for="image">{{ $product->image_path ? 'Ganti foto' : 'Foto' }}</label>
    @if($product->image_path)
        <p><img src="{{ asset('storage/' . $product->image_path) }}" alt="Foto {{ $product->nama }} saat ini"></p>
    @endif
    <input type="file" id="image" name="image" accept="image/*" aria-describedby="image-bantuan image-salah" {{ $salah('image') }}>
    <p class="bantuan" id="image-bantuan">Boleh dikosongkan.</p>
    @error('image')<p class="salah" id="image-salah">{{ $message }}</p>@enderror
</div>

<div class="deret">
    <button type="submit" class="tombol utama">Simpan</button>
    <a href="{{ route('products.index') }}" class="tombol">Batal</a>
</div>
