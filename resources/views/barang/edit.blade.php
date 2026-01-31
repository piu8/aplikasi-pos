<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                {{-- ALERT GLOBAL --}}
                @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    ⚠️ Periksa kembali data yang kamu isi.
                </div>
                @endif

                <form id="barangEditForm" method="POST" action="{{ route('barang.update', $barang->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- KODE BARANG --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Kode Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required
                            class="mt-1 w-full rounded border @error('kode_barang') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('kode_barang')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA BARANG --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required
                            class="mt-1 w-full rounded border @error('nama_barang') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('nama_barang')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TANGGAL EXPIRED --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Tanggal Expired</label>
                        <input type="date" name="tanggal_expired" value="{{ old('tanggal_expired', $barang->tanggal_expired) }}"
                            class="mt-1 w-full rounded border @error('tanggal_expired') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('tanggal_expired')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- STOCK --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Stock <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $barang->stock) }}" required
                            class="mt-1 w-full rounded border @error('stock') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('stock')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- HARGA BELI --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Harga Beli <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" required
                            class="mt-1 w-full rounded border @error('harga_beli') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('harga_beli')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- HARGA JUAL --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Harga Jual <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" required
                            class="mt-1 w-full rounded border @error('harga_jual') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('harga_jual')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ACTION --}}
                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('barang.index') }}"
                            class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                            Batal
                        </a>

                        <button type="button" onclick="openConfirm()"
                            class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-full max-w-sm">
            <h3 class="font-semibold text-lg mb-2">Konfirmasi Update</h3>
            <p class="text-gray-600 mb-4">Apakah kamu yakin ingin memperbarui data barang ini?</p>

            <div class="flex justify-end gap-2">
                <button onclick="closeConfirm()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                <button onclick="submitForm()" class="px-4 py-2 bg-yellow-500 text-white rounded">Ya, Update</button>
            </div>
        </div>
    </div>

    <script>
        function openConfirm() {
            document.getElementById('confirmModal').classList.remove('hidden');
            document.getElementById('confirmModal').classList.add('flex');
        }

        function closeConfirm() {
            document.getElementById('confirmModal').classList.add('hidden');
            document.getElementById('confirmModal').classList.remove('flex');
        }

        function submitForm() {
            document.getElementById('barangEditForm').submit();
        }
    </script>
</x-app-layout>