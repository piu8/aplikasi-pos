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

                {{-- Header: Judul + Tombol --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <h3 class="text-lg font-semibold dark:text-gray-200">Daftar History Pembelian</h3>

                    {{-- Tombol Tambah & Export PDF --}}
                    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                        <a href="{{ route('pembelian.create') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Tambah Pembelian
                        </a>

                        <a href="{{ route('pembelian.exportPDF') }}" target="_blank"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" />
                            </svg>
                            Export PDF
                        </a>
                    </div>
                </div>

                {{-- MOBILE: Card Layout --}}
                <div class="sm:hidden space-y-3">
                    @forelse($pembelians as $pembelian)
                    @foreach($pembelian->details as $detail)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $detail->barang->nama_barang }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">No: {{ $pembelian->no_pembelian }}</p>
                            </div>
                            <span class="flex-shrink-0 px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs font-medium rounded">
                                Qty: {{ $detail->qty }}
                            </span>
                        </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Tanggal:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $pembelian->tanggal->format('d-m-Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Supplier:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $pembelian->supplier->nama_pic }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Harga:</span>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">Rp {{ number_format($detail->harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-600">
                                <span class="text-gray-700 dark:text-gray-300 font-semibold">Total:</span>
                                <span class="text-blue-600 dark:text-blue-400 font-bold">Rp {{ number_format($detail->qty * $detail->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @empty
                    <div class="text-center py-8 text-gray-400 dark:text-gray-500 text-sm">
                        Data pembelian belum ada
                    </div>
                    @endforelse
                </div>

                {{-- DESKTOP: Table Layout --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table id="pembelianTable" class="w-full border-collapse text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">No Pembelian</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Tanggal</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Barang</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-center dark:text-gray-200 font-semibold">Qty</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-left dark:text-gray-200 font-semibold">Supplier</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-200 font-semibold">Harga</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-200 font-semibold">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pembelians as $pembelian)
                            @foreach($pembelian->details as $detail)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $pembelian->no_pembelian }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $pembelian->tanggal->format('d-m-Y') }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $detail->barang->nama_barang }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-center dark:text-gray-300">{{ $detail->qty }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 dark:text-gray-300">{{ $pembelian->supplier->nama_pic }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-300">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-4 py-2.5 text-right dark:text-gray-300">Rp {{ number_format($detail->qty * $detail->harga, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400 dark:text-gray-500">
                                    Data pembelian belum ada
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>