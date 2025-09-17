<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalProduk = \App\Models\Product::count();
    $totalPinjamAktif = \App\Models\Pinjem::count();
    $pinjamHariIni = \App\Models\Pinjem::whereDate('waktu_pinjam', now())->count();
    $produkRusak = \App\Models\Product::where('status_barang', 'Rusak')->count();
    $recentPinjam = \App\Models\Pinjem::with('product')->latest()->take(5)->get();

    return view('dashboard.admin', compact(
        'totalProduk',
        'totalPinjamAktif',
        'pinjamHariIni',
        'produkRusak',
        'recentPinjam'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
