<x-app-layout>
    <div class="py-4 sm:py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Alert sukses --}}
            @if(session('success'))
            <div class="mb-4 p-3 sm:p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-sm rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow">

                {{-- Header: Judul + Tombol Tambah --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <h3 class="text-lg font-semibold dark:text-gray-200">Daftar Barang</h3>

                    <a href="{{ route('barang.create') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Barang
                    </a>
                </div>

                {{-- MOBILE: Card Layout --}}
                <div class="sm:hidden space-y-3">
                    @forelse($barangs as $barang)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $barang->nama_barang }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Kode: {{ $barang->kode_barang }}</p>
                            </div>
                            <span class="flex-shrink-0 px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs font-medium rounded">
                                Stock: {{ $barang->stock }}
                            </span>
                        </div>

                        <div class="space-y-2 mb-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Expired:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $barang->tanggal_expired ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Harga Beli:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">Rp {{ number_format($barang->harga_beli,0,',','.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Harga Jual:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">Rp {{ number_format($barang->harga_jual,0,',','.') }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('barang.edit', $barang->id) }}"
                                class="flex-1 text-center px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition">
                                Edit
                            </a>
                            <button type="button"
                                onclick="openDeleteModal('{{ $barang->id }}', '{{ addslashes($barang->nama_barang) }}')"
                                class="flex-1 text-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm">
                        Data barang belum ada
                    </div>
                    @endforelse
                </div>

                {{-- DESKTOP: Table Layout --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table id="barangTable" class="w-full border-collapse text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Kode</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Nama</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Expired</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-center dark:text-gray-200 font-semibold">Stock</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-200 font-semibold">Harga Beli</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-200 font-semibold">Harga Jual</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-center dark:text-gray-200 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangs as $barang)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $barang->kode_barang }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $barang->nama_barang }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $barang->tanggal_expired ?? '-' }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-center dark:text-gray-300">{{ $barang->stock }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-300">Rp {{ number_format($barang->harga_beli,0,',','.') }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-300">Rp {{ number_format($barang->harga_jual,0,',','.') }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('barang.edit', $barang->id) }}"
                                            class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition">
                                            Edit
                                        </a>
                                        <button type="button"
                                            onclick="openDeleteModal('{{ $barang->id }}', '{{ addslashes($barang->nama_barang) }}')"
                                            class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400 dark:text-gray-500">
                                    Data barang belum ada
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50 px-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-5 sm:p-6 w-full max-w-sm">
            <h3 class="font-semibold text-lg dark:text-gray-200 mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-5" id="deleteMessage">
                Apakah kamu yakin ingin menghapus barang ini?
            </p>

            <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                <button onclick="closeDeleteModal()"
                    class="w-full sm:w-auto px-4 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition order-2 sm:order-1">
                    Batal
                </button>

                <form id="deleteForm" method="POST" class="w-full sm:w-auto order-1 sm:order-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, nama) {
            const form = document.getElementById('deleteForm');
            form.action = `/barang/${id}`;
            document.getElementById('deleteMessage').innerText = `Apakah kamu yakin ingin menghapus barang "${nama}"?`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</x-app-layout>