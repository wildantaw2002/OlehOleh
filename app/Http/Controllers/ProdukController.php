<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Produk;
use App\Http\Requests\ProdukStoreRequest;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $produks = Produk::latest()->paginate(4); // Ubah ke 4 item per halaman
        
        // Fungsi ngitung statistik untuk card
        $totalProduk = Produk::count();
        $avgHarga = Produk::avg('harga');
        
        return view('produks.index', compact('produks', 'totalProduk', 'avgHarga'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('produks.create');
    }

    /**
     * Simpan produk baru ke database (Store).
     */
    public function store(ProdukStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        
        // Handle upload foto
        if ($request->hasFile('foto')) {
            // Store on the "public" disk so files are placed under storage/app/public
            $path = $request->file('foto')->store('produks', 'public');
            // Save path that matches the public/storage URL
            $data['foto'] = 'storage/' . $path; // contoh storage/produks/abcd.jpg
        }

        Produk::create($data);

        return redirect()->route('produks.index')
                         ->with('success', 'Produk oleh-oleh berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk): View
    {
        return view('produks.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk): View
    {
        return view('produks.edit', compact('produk'));
    }

    /**
     * Update produk ke database (Update).
     */
    public function update(ProdukStoreRequest $request, Produk $produk): RedirectResponse
    {
        $data = $request->validated();
        
        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($produk->foto) {
                $oldPath = str_replace('storage/', '', $produk->foto); // produks/...
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // Upload foto nuovo to the public disk
            $path = $request->file('foto')->store('produks', 'public');
            $data['foto'] = 'storage/' . $path;
        }

        $produk->update($data);

        return redirect()->route('produks.index')
                         ->with('success', 'Produk oleh-oleh berhasil diperbarui.');
    }
// ...

    /**
     * Remove the specified resource from storage.
     */
    // app/Http/Controllers/ProdukController.php (Destroy Method)

// ...
    /**
     * Hapus produk dari database (Delete).
     */
    public function destroy(Produk $produk): RedirectResponse
    {
        // Hapus foto dari storage
        if ($produk->foto) {
            $oldPath = str_replace('storage/', '', $produk->foto);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }
        
        $produk->delete();

        return redirect()->route('produks.index')
                         ->with('success', 'Produk oleh-oleh berhasil dihapus.');
    }
}

