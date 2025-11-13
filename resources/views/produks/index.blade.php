@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 border-b pb-2">Daftar Produk Kayu Tangan</h1>

        {{-- Notifikasi sukses --}}
        @if ($message = Session::get('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ $message }}</p>
            </div>
        @endif
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            
            {{-- Card 1: Total Produk --}}
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Jenis Produk</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">
                    {{ number_format($totalProduk ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-400 mt-2">Jumlah item unik yang terdaftar</p>
            </div>
            
            {{-- Card 2: Rata-rata Harga --}}
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Rata-rata Harga Jual</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">
                    Rp {{ number_format($avgHarga ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-400 mt-2">Rata-rata harga semua produk</p>
            </div>

        </div>

        {{-- Tombol tambah --}}
        <div class="flex justify-end mb-4">
            <a class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-md transition duration-150 ease-in-out"
                href="{{ route('produks.create') }}">
                <span class="text-sm leading-none">+</span> Tambah Produk Baru
            </a>
        </div>

        {{-- Tabel Produk --}}
        <div class="overflow-x-auto shadow-lg rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                            Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"
                            width="200px">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($produks as $produk)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $produks->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($produk->foto)
                                    <img src="{{ asset($produk->foto) }}" alt="{{ $produk->nama }}"
                                        class="w-16 h-16 object-cover rounded-md border">
                                @else
                                    <div
                                        class="w-16 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 rounded-md border">
                                        Foto Eror!!</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $produk->nama }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <form action="{{ route('produks.destroy', $produk->id) }}" method="POST"
                                    class="inline-flex items-center space-x-2">
                                    <a class="text-blue-600 hover:text-blue-900 transition duration-150 ease-in-out p-1.5 rounded-md hover:bg-blue-50 text-sm font-medium"
                                        href="{{ route('produks.show', $produk->id) }}">
                                        Detail
                                    </a>
                                    <a class="text-indigo-600 hover:text-indigo-900 transition duration-150 ease-in-out p-1.5 rounded-md hover:bg-indigo-50 text-sm font-medium"
                                        href="{{ route('produks.edit', $produk->id) }}">
                                        Edit
                                    </a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 transition duration-150 ease-in-out p-1.5 rounded-md hover:bg-red-50 text-sm font-medium"
                                        onclick="return confirm('Yakin ingin menghapus produk {{ $produk->nama }}?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 bg-white">Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination dengan info halaman --}}
        <div class="mt-6 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
            <div class="flex flex-1 justify-between sm:hidden">
                @if ($produks->previousPageUrl())
                    <a href="{{ $produks->previousPageUrl() }}" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Sebelumnya
                    </a>
                @endif
                @if ($produks->nextPageUrl())
                    <a href="{{ $produks->nextPageUrl() }}" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Berikutnya
                    </a>
                @endif
            </div>
            
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menampilkan
                        <span class="font-medium">{{ $produks->firstItem() ?? 0 }}</span>
                        sampai
                        <span class="font-medium">{{ $produks->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-medium">{{ $produks->total() }}</span>
                        produk
                    </p>
                </div>
                
                <div>
                    {!! $produks->links() !!}
                </div>
            </div>
        </div>
    </div>
@endsection