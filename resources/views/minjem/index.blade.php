<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-extrabold text-gray-100">Daftar Peminjaman</h1>
        </div>

        <!-- Tabel Peminjaman -->
        <div class="overflow-x-auto bg-gray-900 rounded-xl shadow-xl border border-gray-700">
            <table class="w-full text-sm text-left text-gray-300">
                <thead>
                    <tr class="text-xs uppercase bg-gray-800 text-gray-400 tracking-wider">
                        <th class="px-6 py-4">Nama Peminjam</th>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Waktu Pinjam</th>
                        <th class="px-6 py-4">Waktu Kembali</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjams as $pinjam)
                        <tr class="border-b border-gray-700 hover:bg-gray-800 transition">
                            <td class="px-6 py-4 font-semibold text-white">{{ $pinjam->nama_peminjam }}</td>
                            <td class="px-6 py-4">{{ $pinjam->product->nama_barang }}</td>
                            <td class="px-6 py-4">{{ $pinjam->waktu_pinjam}}</td>
                            <td class="px-6 py-4">{{ $pinjam->waktu_kembali}}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($pinjam->status == 'Pending') bg-yellow-700 text-yellow-200
                                    @elseif($pinjam->status == 'Disetujui') bg-green-700 text-green-200
                                    @elseif($pinjam->status == 'Ditolak') bg-red-700 text-red-200
                                    @else bg-blue-700 text-blue-200 @endif">
                                    {{ $pinjam->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($pinjam->status == 'Pending')
                                    <div class="flex justify-center gap-2">
                                        <!-- Approve -->
                                        <form action="{{ route('minjem.approve', $pinjam->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs rounded-lg shadow transition">
                                                Approve
                                            </button>
                                        </form>

                                        <!-- Decline -->
                                        <form action="{{ route('minjem.decline', $pinjam->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded-lg shadow transition">
                                                Decline
                                            </button>
                                        </form>
                                    </div>
                                @elseif($pinjam->status == 'Disetujui')
                                    <form action="{{ route('minjem.complete', $pinjam->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-lg shadow transition">
                                            Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs italic">Tidak ada aksi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">
                                Belum ada peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($pinjams->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $pinjams->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
