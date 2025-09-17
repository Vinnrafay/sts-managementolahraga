<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // filter kalau ada pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'LIKE', "%{$search}%")
                  ->orWhere('status_barang', 'LIKE', "%{$search}%");
        }

        // paginate 5 item per halaman
        $products = $query->latest()->paginate(5);

        return view('olahraga.index', compact('products'));
    }

    public function create()
    {
        return view('olahraga.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/assetimg'), $imageName);
            $validatedData['gambar'] = 'uploads/assetimg/' . $imageName;
        }

        Product::create($validatedData);

        return redirect()->route('olahraga.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('olahraga.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'status_barang' => 'required|string|max:255',
            'jumlah_barang' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && file_exists(public_path($product->gambar))) {
                unlink(public_path($product->gambar));
            }

            $image = $request->file('gambar');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/assetimg'), $imageName);
            $validatedData['gambar'] = 'uploads/assetimg/' . $imageName;
        }

        $product->update($validatedData);

        return redirect()->route('olahraga.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && file_exists(public_path($product->gambar))) {
            unlink(public_path($product->gambar));
        }

        $product->delete();

        return redirect()->route('olahraga.index')->with('success', 'Produk berhasil dihapus!');
    }
}
