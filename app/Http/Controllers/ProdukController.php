<?php

namespace App\Http\Controllers;

use App\Models\Produk; // Import Model Produk Anda
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar semua produk (Index - READ)
     */
    public function index()
    {
        // Ambil semua data dari tabel 'produks'
        $produks = Produk::all(); 
        
        // Kirim data ke view 'produks/index'
        return view('produks.index', compact('produks'));
    }

    /**
     * Menampilkan form untuk membuat produk baru (Create - Tampilan Form)
     */
    public function create()
    {
        // Tampilkan view 'produks/create' yang sudah Anda buat
        return view('produks.create');
    }

    /**
     * Menyimpan produk baru ke database (Store - CREATE Logika)
     */
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0', // Pastikan tipe data sesuai
            // Sesuaikan dengan nama kolom yang ada di migrasi Anda (misalnya 'stok' jika ada)
            'deskripsi' => 'nullable|string', 
        ]);

        // 2. Buat instance Model Produk dan simpan ke database
        Produk::create($request->all()); // Gunakan $request->all() jika fillable sudah lengkap

        // 3. Redirect kembali ke halaman daftar produk
        return redirect()->route('produks.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // ... method-method edit, update, show, destroy lainnya
}