<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <h1 class="text-3xl font-bold text-white">Manajemen Produk</h1>

            <div class="flex flex-col sm:flex-row gap-3">
                <!-- Search -->
                <form action="{{ route('olahraga.index') }}" method="GET" class="flex w-full sm:w-72">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari produk..."
                           class="px-4 py-2 rounded-l-lg bg-gray-800 border border-gray-700 text-gray-200 text-sm w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-r-lg transition">
                        Cari
                    </button>
                </form>

                <!-- Tambah Produk -->
                <a href="{{ route('olahraga.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg shadow transition">
                    Tambah Produk
                </a>
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
                <div class="group relative bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:scale-105 transform transition">
                    <!-- Gambar -->
                    <div class="h-40 w-full overflow-hidden">
                        @if($product->gambar)
                            <img src="{{ asset($product->gambar) }}" alt="{{ $product->nama_barang }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full bg-gray-700 text-gray-400">
                                No Image
                            </div>
                        @endif
                    </div>

                    <!-- Konten -->
                    <div class="p-4 space-y-2">
                        <h2 class="text-white font-semibold text-lg truncate">{{ $product->nama_barang }}</h2>

                        <div class="flex flex-wrap gap-2">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                @if($product->status_barang == 'Baik') bg-green-700 text-green-200
                                @elseif($product->status_barang == 'Rusak') bg-red-700 text-red-200
                                @else bg-yellow-700 text-yellow-200 @endif">
                                {{ $product->status_barang }}
                            </span>

                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                {{ $product->jumlah_barang > 0 ? 'bg-green-700 text-green-200' : 'bg-red-700 text-red-200' }}">
                                {{ $product->jumlah_barang > 0 ? $product->jumlah_barang . ' tersedia' : 'Habis' }}
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons (muncul saat hover) -->
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition">
                        <a href="{{ route('olahraga.edit', $product->id) }}"
                           class="p-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow"
                           title="Edit Produk">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m4 0h2m-6 4h6m-6 4h6m-6 4h6M5 5h2m0 4H5m0 4h2m0 4H5m0 4h2" />
                            </svg>
                        </a>

                        <form action="{{ route('olahraga.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin mau hapus produk ini?')"
                                    class="p-3 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow"
                                    title="Hapus Produk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v2h8V5a2 2 0 00-2-2z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-gray-400 italic">
                    Belum ada produk.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
