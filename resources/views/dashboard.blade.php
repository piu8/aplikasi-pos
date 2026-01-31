<x-app-layout>
    {{-- Modal login berhasil di tengah layar --}}
    @if(session('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition
        x-init="setTimeout(() => show = false, 3000)"
        class="fixed inset-0 flex items-center justify-center z-50 px-4">

        <div class="bg-green-500 text-white px-5 py-4 sm:px-8 sm:py-6 rounded-xl shadow-2xl flex items-center gap-3 sm:gap-4 max-w-sm w-full sm:max-w-none sm:w-auto">
            <svg class="w-6 h-6 sm:w-8 sm:h-8 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 13l4 4L19 7"></path>
            </svg>
            <span class="text-sm sm:text-lg font-semibold">{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto font-bold text-white text-xl">&times;</button>
        </div>
    </div>
    @endif

    <div class="py-4 sm:py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">

            {{-- FILTER TANGGAL --}}
            <form method="GET" class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow mb-5">
                <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                    <div class="flex-1 min-w-0">
                        <label class="block text-sm text-gray-500 dark:text-gray-300 mb-1">Dari</label>
                        <input type="date" name="from" value="{{ $from }}"
                            class="w-full border rounded-lg px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex-1 min-w-0">
                        <label class="block text-sm text-gray-500 dark:text-gray-300 mb-1">Sampai</label>
                        <input type="date" name="to" value="{{ $to }}"
                            class="w-full border rounded-lg px-3 py-2 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex gap-2 sm:shrink-0">
                        <button type="submit" class="flex-1 sm:flex-none px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                            Filter
                        </button>
                        <a href="{{ route('dashboard') }}"
                            class="flex-1 sm:flex-none px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition text-center">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- KPI --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
                <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-lg shadow">
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">Total Omzet</p>
                    <p class="text-lg sm:text-xl font-bold text-green-600 mt-1 truncate">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-lg shadow">
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">Total Transaksi</p>
                    <p class="text-lg sm:text-xl font-bold dark:text-gray-200 mt-1">
                        {{ $totalTransaksi }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-lg shadow">
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">Barang Terjual</p>
                    <p class="text-lg sm:text-xl font-bold dark:text-gray-200 mt-1">
                        {{ $totalBarang }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-3 sm:p-4 rounded-lg shadow">
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 truncate">Rata-rata / Transaksi</p>
                    <p class="text-lg sm:text-xl font-bold text-blue-600 mt-1 truncate">
                        Rp {{ number_format($rataRata, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- GRAFIK --}}
            <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow mb-5">
                <h3 class="font-semibold mb-4 dark:text-gray-200 text-sm sm:text-base">Grafik Penjualan</h3>
                <div style="position: relative; height: 220px;" class="sm:!h-[300px] lg:!h-[400px]">
                    <canvas id="chart"
                        data-labels='@json($labels)'
                        data-values='@json($data)'>
                    </canvas>
                </div>
            </div>

            {{-- LAPORAN HARIAN --}}
            <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow">
                <h3 class="font-semibold mb-4 dark:text-gray-200 text-sm sm:text-base">Laporan Harian</h3>

                <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
                    <table class="w-full border-collapse text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="border border-gray-200 dark:border-gray-600 px-3 py-2.5 text-left dark:text-gray-200 font-semibold whitespace-nowrap">Tanggal</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-3 py-2.5 text-center dark:text-gray-200 font-semibold whitespace-nowrap">Transaksi</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-3 py-2.5 text-center dark:text-gray-200 font-semibold whitespace-nowrap">Barang</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-3 py-2.5 text-right dark:text-gray-200 font-semibold whitespace-nowrap">Omzet</th>
                                <th class="border border-gray-200 dark:border-gray-600 px-3 py-2.5 text-right dark:text-gray-200 font-semibold whitespace-nowrap">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penjualan as $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                <td class="border border-gray-200 dark:border-gray-600 px-3 py-2 dark:text-gray-200 whitespace-nowrap">{{ $row['tanggal'] }}</td>
                                <td class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-center dark:text-gray-200">
                                    {{ $row['transaksi'] }}
                                </td>
                                <td class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-center dark:text-gray-200">
                                    {{ $row['barang_terjual'] }}
                                </td>
                                <td class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-right dark:text-gray-200 whitespace-nowrap">
                                    Rp {{ number_format($row['total'], 0, ',', '.') }}
                                </td>
                                <td class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-right dark:text-gray-200 whitespace-nowrap">
                                    Rp {{ number_format($row['avg'], 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-400 dark:text-gray-500">
                                    Data tidak ditemukan untuk periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- CHART JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const canvas = document.getElementById('chart');
        if (canvas) {
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: JSON.parse(canvas.dataset.labels),
                    datasets: [{
                        label: 'Total Penjualan',
                        data: JSON.parse(canvas.dataset.values),
                        backgroundColor: 'rgba(34,197,94,0.7)',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                font: {
                                    size: 12
                                },
                                color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#374151'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                maxRotation: 45,
                                font: {
                                    size: 11
                                },
                                color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280'
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    size: 11
                                },
                                color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280',
                                callback: val => 'Rp ' + val.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>