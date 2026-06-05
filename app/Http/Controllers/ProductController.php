<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan halaman daftar produk
    public function index()
    {
        $products = Product::all();
        return view('product.index', compact('products'));
    }

    // Menampilkan halaman form tambah produk
    public function create()
    {
        return view('product.create');
    }

    // Menyimpan data produk baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);

        Product::create($request->all());
        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan halaman form edit produk
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // Menyimpan perubahan data produk
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);

        $product->update($request->all());
        return redirect()->route('product.index')->with('success', 'Produk berhasil diupdate!');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus!');
    }
}