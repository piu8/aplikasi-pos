<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Transaksi Penjualan
        </h2>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow">

                {{-- ALERT ERROR GLOBAL --}}
                @if ($errors->any())
                <div class="mb-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-200 p-3 rounded-lg text-sm">
                    ⚠️ Periksa kembali data yang kamu isi.
                </div>
                @endif

                <form id="penjualanForm" method="POST" action="{{ route('penjualan.store') }}">
                    @csrf

                    {{-- No Penjualan --}}
                    <div class="mb-4 sm:mb-6">
                        <label class="block text-sm font-medium mb-2 dark:text-gray-200">
                            No Penjualan
                        </label>
                        <input type="text"
                            value="{{ $noPenjualan }}"
                            readonly
                            class="w-full rounded-lg bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600
                               text-gray-700 dark:text-gray-200 px-3 py-2 cursor-not-allowed text-sm sm:text-base">
                    </div>

                    <input type="hidden" name="no_penjualan" value="{{ $noPenjualan }}">

                    {{-- MOBILE: Card Layout --}}
                    <div class="sm:hidden space-y-4 mb-4" id="itemsMobile">
                        <div class="item-card border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <div class="space-y-3">
                                {{-- Barang --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                        Barang <span class="text-red-500">*</span>
                                    </label>
                                    <select name="items[0][barang_id]" class="barang-select border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded-lg text-sm px-3 py-2" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $barang)
                                        <option value="{{ $barang->id }}" data-stock="{{ $barang->stock }}" data-harga="{{ $barang->harga_jual }}">
                                            {{ $barang->nama_barang }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Stok --}}
                                <div class="flex justify-between items-center py-2 border-t border-gray-200 dark:border-gray-600">
                                    <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Stok Tersedia:</span>
                                    <span class="stok text-sm font-semibold text-gray-800 dark:text-gray-200">0</span>
                                </div>

                                {{-- Qty & Harga --}}
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            Qty <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="items[0][qty]" class="qty border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded-lg text-sm px-3 py-2" min="1" value="0" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            Harga
                                        </label>
                                        <input type="number" name="items[0][harga]" class="harga border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded-lg text-sm px-3 py-2" readonly>
                                    </div>
                                </div>

                                {{-- Subtotal --}}
                                <div class="flex justify-between items-center pt-2 border-t border-gray-200 dark:border-gray-600">
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Subtotal:</span>
                                    <span class="subtotal text-base font-bold text-blue-600 dark:text-blue-400">Rp 0</span>
                                </div>

                                {{-- Delete Button (hidden for first item) --}}
                                <div class="delete-btn-container hidden pt-2">
                                    <button type="button" onclick="this.closest('.item-card').remove(); calculate()" class="w-full px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                                        Hapus Item
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DESKTOP: Table Layout --}}
                    <div class="hidden sm:block overflow-x-auto mb-4">
                        <table class="w-full border-collapse border border-gray-300 dark:border-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-left text-sm dark:text-gray-200">Barang <span class="text-red-500">*</span></th>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-center text-sm dark:text-gray-200">Stok</th>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-center text-sm dark:text-gray-200">Qty <span class="text-red-500">*</span></th>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-right text-sm dark:text-gray-200">Harga</th>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-right text-sm dark:text-gray-200">Subtotal</th>
                                    <th class="border border-gray-200 dark:border-gray-600 px-3 py-2 text-center text-sm dark:text-gray-200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="items">
                                <tr>
                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2">
                                        <select name="items[0][barang_id]" class="barang-select border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded text-sm px-2 py-1" required>
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}" data-stock="{{ $barang->stock }}" data-harga="{{ $barang->harga_jual }}">
                                                {{ $barang->nama_barang }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2 text-center stok dark:text-gray-300">0</td>

                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2">
                                        <input type="number" name="items[0][qty]" class="qty border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded text-sm px-2 py-1" min="1" value="0" required>
                                    </td>

                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2">
                                        <input type="number" name="items[0][harga]" class="harga border dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 w-full rounded text-sm px-2 py-1" readonly>
                                    </td>

                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2 text-right subtotal dark:text-gray-300">0</td>

                                    <td class="border border-gray-200 dark:border-gray-600 px-2 py-2 text-center dark:text-gray-300">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="addItem" class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg mb-4 text-sm font-medium transition">
                        + Tambah Barang
                    </button>

                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-base sm:text-lg font-semibold dark:text-gray-200">Total:</span>
                            <span class="text-lg sm:text-xl font-bold text-blue-600 dark:text-blue-400">
                                Rp <span id="total">0</span>
                            </span>
                        </div>
                    </div>

                    <button type="button" onclick="openConfirm()" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg font-medium transition">
                        Simpan Penjualan
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50 px-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-5 sm:p-6 w-full max-w-sm">
            <h3 class="font-semibold text-lg dark:text-gray-200 mb-2">Konfirmasi Simpan</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-5">Apakah kamu yakin ingin menyimpan transaksi ini?</p>

            <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                <button onclick="closeConfirm()" class="w-full sm:w-auto px-4 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition order-2 sm:order-1">
                    Batal
                </button>
                <button onclick="submitForm()" class="w-full sm:w-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition order-1 sm:order-2">
                    Ya, Simpan
                </button>
            </div>
        </div>
    </div>

</x-app-layout>

<script>
    let index = 1;

    document.getElementById('addItem').onclick = () => {
        // Check if mobile or desktop
        const isMobile = window.innerWidth < 640;

        if (isMobile) {
            // Clone mobile card
            const card = document.querySelector('.item-card').cloneNode(true);
            card.querySelectorAll('input').forEach(i => i.value = i.classList.contains('qty') ? 0 : '');
            card.querySelector('.subtotal').innerText = 'Rp 0';
            card.querySelector('.stok').innerText = '0';
            card.querySelector('.barang-select').selectedIndex = 0;

            // Update name attributes
            card.innerHTML = card.innerHTML.replace(/\[0\]/g, `[${index}]`);

            // Show delete button
            card.querySelector('.delete-btn-container').classList.remove('hidden');

            document.getElementById('itemsMobile').appendChild(card);
        } else {
            // Clone desktop table row
            const row = document.querySelector('#items tr').cloneNode(true);
            row.querySelectorAll('input').forEach(i => i.value = i.classList.contains('qty') ? 0 : '');
            row.querySelector('.subtotal').innerText = 0;
            row.querySelector('.stok').innerText = 0;
            row.querySelector('.barang-select').selectedIndex = 0;

            row.innerHTML = row.innerHTML.replace(/\[0\]/g, `[${index}]`);
            row.querySelector('td:last-child').innerHTML =
                `<button type="button" onclick="this.closest('tr').remove(); calculate()" class="text-red-600 hover:text-red-700 hover:underline text-sm font-medium">Hapus</button>`;

            document.getElementById('items').appendChild(row);
        }

        index++;
    };

    // Update harga dan stok saat barang dipilih
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('barang-select')) {
            const stock = e.target.selectedOptions[0]?.dataset.stock || 0;
            const harga = e.target.selectedOptions[0]?.dataset.harga || 0;

            // For mobile cards
            const card = e.target.closest('.item-card');
            if (card) {
                card.querySelector('.stok').innerText = stock;
                card.querySelector('.harga').value = harga;
            }

            // For desktop table rows
            const row = e.target.closest('tr');
            if (row) {
                row.querySelector('.stok').innerText = stock;
                row.querySelector('.harga').value = harga;
            }

            calculate();
        }
    });

    // Kalkulasi subtotal & total
    function calculate() {
        let total = 0;

        // Calculate from mobile cards
        document.querySelectorAll('.item-card').forEach(card => {
            const qty = parseFloat(card.querySelector('.qty')?.value) || 0;
            const harga = parseFloat(card.querySelector('.harga')?.value) || 0;
            const subtotal = qty * harga;
            card.querySelector('.subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            total += subtotal;
        });

        // Calculate from desktop table
        document.querySelectorAll('#items tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty')?.value) || 0;
            const harga = parseFloat(row.querySelector('.harga')?.value) || 0;
            const subtotal = qty * harga;
            row.querySelector('.subtotal').innerText = subtotal.toLocaleString('id-ID');
            total += subtotal;
        });

        document.getElementById('total').innerText = total.toLocaleString('id-ID');
    }

    document.addEventListener('input', calculate);

    function openConfirm() {
        document.getElementById('confirmModal').classList.remove('hidden');
        document.getElementById('confirmModal').classList.add('flex');
    }

    function closeConfirm() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.getElementById('confirmModal').classList.remove('flex');
    }

    function submitForm() {
        document.getElementById('penjualanForm').submit();
    }

    // Close modal on outside click
    document.getElementById('confirmModal').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });
</script>