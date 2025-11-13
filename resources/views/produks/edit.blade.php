@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white shadow-lg rounded-lg p-6 sm:p-8">
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h1 class="text-2xl font-semibold text-gray-900">Edit Produk: {{ $produk->nama }}</h1>
            <a class="text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out text-sm font-medium" 
               href="{{ route('produks.index') }}">
                &larr; Kembali ke Daftar Produk
            </a>
        </div>

        <form action="{{ route('produks.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Wajib menggunakan method PUT untuk operasi update --}}
            
            <div class="space-y-6">
                
                {{-- Nama Produk --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500 @error('nama') border-red-500 @enderror"
                           placeholder="Nama produk">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500 @error('harga') border-red-500 @enderror"
                           placeholder="Harga produk">
                    @error('harga')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" 
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500 @error('deskripsi') border-red-500 @enderror"
                              placeholder="Deskripsi produk...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto Produk Saat Ini --}}
                <div class="pt-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini:</label>
                    @if ($produk->foto)
                        <img src="{{ asset($produk->foto) }}" alt="Foto {{ $produk->nama }}" class="w-32 h-32 object-cover rounded-lg border border-gray-300">
                    @else
                        <p class="text-sm text-gray-500">Tidak ada foto produk.</p>
                    @endif
                </div>

                {{-- Ganti Foto Produk --}}
                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Produk (Kosongkan jika tidak ingin ganti)</label>
                    <input type="file" id="foto" name="foto" 
                           class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100 cursor-pointer
                                @error('foto') border border-red-500 rounded-lg @enderror">
                    @error('foto')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow-md transition duration-150 ease-in-out">
                    Perbarui Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection