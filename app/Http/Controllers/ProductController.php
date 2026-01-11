<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Penting untuk mengecek login & role

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk (Bisa diakses Admin & User)
     */
    public function index()
    {
        return view('products.index');
    }

    /**
     * Menampilkan form tambah produk (Hanya Admin)
     */
    public function create()
    {
        // Hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('products.create');
    }

    /**
     * Menyimpan produk baru (Hanya Admin)
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // (Logic untuk simpan data biasanya diletakkan di sini)

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully');
    }

    /**
     * Menampilkan form edit produk (Hanya Admin)
     */
    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('products.edit');
    }

    /**
     * Menghapus produk (Hanya Admin)
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully');
    }
}
