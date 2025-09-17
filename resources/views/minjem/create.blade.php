    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Form Peminjaman</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-gray-900 text-gray-100">

        <div class="max-w-3xl mx-auto py-10 px-6">
            <!-- Header -->
            <h1 class="text-2xl font-extrabold mb-8 border-b border-gray-700 pb-3">
                Form Peminjaman
            </h1>

            <!-- Card -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-8 space-y-6">
                <!-- Info Barang -->
                <div class="border-b border-gray-700 pb-4">
                    <h3 class="text-lg font-bold text-gray-100">
                        {{ $product->nama_barang }}
                    </h3>
                    <p class="text-sm text-gray-400">
                        Stok tersedia: <span class="font-semibold text-indigo-400">{{ $product->jumlah_barang }}</span>
                    </p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('minjem.store') }}" class="space-y-6">
                    @csrf

                    <!-- Hidden Product ID -->
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Nama Peminjam -->
                    <div>
                        <label for="nama_peminjam" class="block mb-2 text-sm font-semibold text-gray-200">Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" id="nama_peminjam"
                            class="bg-gray-700 border border-gray-600 text-gray-200 text-sm rounded-lg block w-full p-3 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                            placeholder="Masukkan nama kamu" value="{{ old('nama_peminjam') }}" required>
                        @error('nama_peminjam')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu Pinjam -->
                    <div>
                        <label for="waktu_pinjam" class="block mb-2 text-sm font-semibold text-gray-200">Waktu Pinjam</label>
                        <input type="datetime-local" name="waktu_pinjam" id="waktu_pinjam"
                            class="bg-gray-700 border border-gray-600 text-gray-200 text-sm rounded-lg block w-full p-3 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                            value="{{ old('waktu_pinjam') }}" required>
                        @error('waktu_pinjam')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu Kembali -->
                    <div>
                        <label for="waktu_kembali" class="block mb-2 text-sm font-semibold text-gray-200">Waktu Kembali</label>
                        <input type="datetime-local" name="waktu_kembali" id="waktu_kembali"
                            class="bg-gray-700 border border-gray-600 text-gray-200 text-sm rounded-lg block w-full p-3 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                            value="{{ old('waktu_kembali') }}" required>
                        @error('waktu_kembali')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('welcome') }}"
                        class="px-5 py-2 rounded-lg bg-gray-600 hover:bg-gray-500 text-white text-sm font-medium transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition shadow-md">
                            Pinjam Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </body>
    </html>
