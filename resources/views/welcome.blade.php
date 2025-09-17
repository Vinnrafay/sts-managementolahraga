<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Barang</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    {{-- Header --}}
    <header class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-50 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto py-4 px-6 flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 tracking-tight">
                📦 Daftar Barang
            </h2>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('welcome') }}" 
                  class="flex items-center gap-2">
                <div class="relative flex">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari barang..."
                           class="px-3 py-2 w-56 rounded-l-lg border border-gray-300 dark:border-gray-700 
                                  bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 
                                  focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </header>

    {{-- Flash --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-green-600 text-white shadow-lg">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-600 text-white shadow-lg">{{ session('error') }}</div>
        @endif
    </div>

    {{-- Content --}}
    <main class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @php
                    $validProducts = $products->filter(fn($p) => $p->status_barang !== 'Rusak');
                @endphp

                @forelse ($validProducts as $product)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md hover:shadow-2xl transition transform hover:-translate-y-1 overflow-hidden flex flex-col border border-gray-200 dark:border-gray-700">
                        {{-- Gambar Barang --}}
                        @if ($product->gambar)
                            <div class="relative">
                                <img src="{{ Storage::url($product->gambar) }}"
                                     alt="{{ $product->nama_barang }}"
                                     class="w-full h-48 object-cover">
                                {{-- Badge jumlah --}}
                                <span class="absolute top-2 right-2 bg-black/70 text-white text-xs px-2 py-1 rounded-md">
                                    {{ $product->jumlah_barang }}x
                                </span>
                            </div>
                        @else
                            <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 text-sm">
                                Tidak ada gambar
                            </div>
                        @endif

                        {{-- Isi Card --}}
                        <div class="flex flex-col flex-1 p-5">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2 line-clamp-1">
                                {{ $product->nama_barang }}
                            </h3>

                            {{-- Status Barang --}}
                            <div class="mb-3">
                                <span class="text-xs font-medium px-3 py-1 rounded-full
                                    @if($product->status_barang === 'Bagus')
                                        bg-green-100 text-green-700
                                    @elseif($product->status_barang === 'Perlu Perbaikan')
                                        bg-yellow-100 text-yellow-700
                                    @else
                                        bg-gray-200 text-gray-600
                                    @endif">
                                    {{ $product->status_barang }}
                                </span>
                            </div>

                            @php
                                $pendingCount = $product->pending_count ?? 0;
                                $approvedCount = $product->approved_count ?? 0;
                            @endphp

                            {{-- Status Pinjam --}}
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                @if($approvedCount > 0)
                                    <span class="text-yellow-600 font-medium">Sedang dipinjam</span>
                                @elseif($pendingCount > 0)
                                    <span class="text-orange-600 font-medium">Menunggu persetujuan</span>
                                @elseif($product->jumlah_barang > 0)
                                    <span class="text-green-600 font-medium">Tersedia</span>
                                @else
                                    <span class="text-gray-500">Tidak tersedia</span>
                                @endif
                            </p>

                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                Jumlah tersedia: <span class="font-semibold">{{ $product->jumlah_barang }}</span>
                            </p>

                            {{-- Button --}}
                            <div class="mt-auto">
                                @if($approvedCount > 0)
                                    <button disabled class="w-full bg-yellow-500/90 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                                        Sedang Dipinjam
                                    </button>
                                @elseif($pendingCount > 0)
                                    <button disabled class="w-full bg-orange-500/90 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                                        Menunggu Persetujuan
                                    </button>
                                @elseif($product->jumlah_barang > 0)
                                    <a href="{{ url('minjem/create/' . $product->id) }}"
                                       class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                        Pinjam
                                    </a>
                                @else
                                    <button disabled class="w-full bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                                        Tidak Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 text-gray-400 italic text-lg">
                        Belum ada barang tersedia.
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-10 flex justify-center">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </main>
</body>
</html>
