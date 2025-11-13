<?php
// app/Http/Requests/ProdukStoreRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdukStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Sesuaikan dengan kebutuhan otorisasi Anda. Untuk CRUD dasar, bisa true.
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Tentukan ID produk jika ini adalah update (PUT), jika tidak, null (untuk create/POST)
        $produkId = $this->route('produk'); 

        // Aturan validasi untuk proses CREATE atau UPDATE
        return [
            'nama' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:1000',
            // ATURAN UNTUK UKURAN FOTO
            'foto' => [
                $produkId ? 'nullable' : 'required', // Wajib saat create, opsional saat update
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048', //  Batasi ukuran file hingga 2 MB
            ],
        ];
    }
    
    /**
     * Kustomisasi pesan kesalahan jika diperlukan.
     */
    public function messages(): array
    {
        return [
            'foto.max' => 'Ukuran file foto terlalu besar. Maksimal yang diizinkan adalah 2 MB.',
        ];
    }
}