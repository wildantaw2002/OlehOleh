@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white shadow-lg rounded-lg p-6 sm:p-8">
        {{-- Header dengan konsistensi typography --}}
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-2xl font-semibold text-gray-900">Detail Produk</h1>
            <a class="text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out text-sm font-medium flex items-center gap-1" 
               href="{{ route('produks.index') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="md:flex md:gap-8">
            {{-- Bagian Kiri: Foto dengan ukuran konsisten --}}
            <div class="md:w-1/2 mb-6 md:mb-0">
                @if ($produk->foto)
                    <div class="aspect-w-4 aspect-h-3">
                        <img src="{{ asset($produk->foto) }}" 
                             alt="{{ $produk->nama }}" 
                             class="w-full h-full object-cover rounded-lg shadow-md border border-gray-200">
                    </div>
                @else
                    <div class="aspect-w-4 aspect-h-3 bg-gray-100 flex items-center justify-center rounded-lg border border-gray-200">
                        <span class="text-gray-400 text-sm">Tidak ada foto</span>
                    </div>
                @endif
            </div>

            {{-- Bagian Kanan: Detail dengan typography konsisten --}}
            <div class="md:w-2/3 space-y-6">
                <div class="border-b pb-4">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Nama Produk</h3>
                    <p class="text-lg font-medium text-gray-900">{{ $produk->nama }}</p>
                </div>

                <div class="border-b pb-4">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Harga</h3>
                    <p class="text-lg font-semibold text-gray-900">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div class="pb-4">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Deskripsi</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $produk->deskripsi }}</p>
                </div>
                
                {{-- Timestamps dengan style konsisten --}}
                <div class="border-t pt-4">
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Info Tambahan</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Ditambahkan</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">
                                {{ $produk->created_at->format('d M Y') }}
                                <span class="text-gray-500">{{ $produk->created_at->format('H:i') }}</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase">Terakhir Diperbarui</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">
                                {{ $produk->updated_at->format('d M Y') }}
                                <span class="text-gray-500">{{ $produk->updated_at->format('H:i') }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tombol aksi dengan style konsisten --}}
                <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
                    <a href="{{ route('produks.edit', $produk->id) }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Produk
                    </a>
                    
                    <form action="{{ route('produks.destroy', $produk->id) }}" 
                          method="POST" 
                          class="inline-block"
                          onsubmit="return confirm('Yakin ingin menghapus {{ $produk->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md shadow-sm transition duration-150">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection