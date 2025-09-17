<?php

namespace App\Http\Controllers;

use App\Models\Pinjem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PinjemController extends Controller
{
    /**
     * Tampilkan daftar semua peminjaman
     */
    public function index()
    {
        // Update otomatis jika udah lewat waktu_kembali
        $selesai = Pinjem::where('waktu_kembali', '<', now())
                        ->where('status', 'Disetujui')
                        ->get();

        foreach ($selesai as $pinjam) {
            $pinjam->update(['status' => 'Selesai']);
            $pinjam->product->increment('jumlah_barang', 1);
        }

        // Ambil data peminjaman terbaru
        $pinjams = Pinjem::with('product')->latest()->paginate(10);

        return view('minjem.index', compact('pinjams'));
    }

    /**
     * Form create peminjaman untuk 1 produk
     */
    public function create(Request $request)
    {
        $product = Product::findOrFail($request->id);
        return view('minjem.create', compact('product'));
    }

    /**
     * Simpan peminjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|exists:products,id',
            'nama_peminjam' => 'required|string|max:255',
            'waktu_pinjam'  => 'required|date',
            'waktu_kembali' => 'required|date|after_or_equal:waktu_pinjam',
        ]);

        Pinjem::create([
            'product_id'    => $request->product_id,
            'nama_peminjam' => $request->nama_peminjam,
            'waktu_pinjam'  => $request->waktu_pinjam,
            'waktu_kembali' => $request->waktu_kembali,
            'status'        => 'Pending', // default status
        ]);

        return redirect()->route('welcome')
                         ->with('success', 'Peminjaman berhasil dicatat, menunggu persetujuan admin.');
    }

    /**
     * Approve peminjaman
     */
    public function approve($id)
    {
        $pinjam = Pinjem::findOrFail($id);
        $pinjam->status = 'Disetujui';
        $pinjam->save();

        // Kurangi stok produk
        $product = $pinjam->product;
        if ($product && $product->jumlah_barang > 0) {
            $product->jumlah_barang -= 1;
            $product->save();
        }

        return redirect()->route('minjem.index')->with('success', 'Peminjaman disetujui!');
    }

    public function decline($id)
    {
        $pinjam = Pinjem::findOrFail($id);
        $pinjam->status = 'Ditolak';
        $pinjam->save();

        return redirect()->route('minjem.index')->with('success', 'Peminjaman ditolak!');
    }

    public function complete($id)
    {
        $pinjam = Pinjem::findOrFail($id);
        $pinjam->status = 'Selesai';
        $pinjam->save();

        // Balikin stok barang
        $product = $pinjam->product;
        if ($product) {
            $product->jumlah_barang += 1;
            $product->save();
        }

        return redirect()->route('minjem.index')->with('success', 'Peminjaman selesai!');
    }

    // Placeholder CRUD
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
