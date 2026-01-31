<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Supplier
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

                <form id="supplierForm" method="POST" action="{{ route('supplier.store') }}" class="space-y-4">
                    @csrf

                    {{-- NO SUPPLIER --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">No Supplier <span class="text-red-500">*</span></label>
                        <input type="text" name="supplier_no" value="{{ old('supplier_no') }}" required
                            class="mt-1 w-full rounded border @error('supplier_no') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('supplier_no')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA PIC --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Nama PIC <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pic" value="{{ old('nama_pic') }}" required
                            class="mt-1 w-full rounded border @error('nama_pic') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        @error('nama_pic')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" required
                            class="mt-1 w-full rounded border @error('alamat') border-red-500 @enderror dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">{{ old('alamat') }}</textarea>
                        @error('alamat')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ACTION --}}
                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('supplier.index') }}"
                            class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                            Batal
                        </a>

                        <button type="button" onclick="openConfirm()"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-full max-w-sm">
            <h3 class="font-semibold text-lg mb-2">Konfirmasi Simpan</h3>
            <p class="text-gray-600 mb-4">Apakah kamu yakin ingin menambahkan supplier ini?</p>

            <div class="flex justify-end gap-2">
                <button onclick="closeConfirm()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                <button onclick="submitForm()" class="px-4 py-2 bg-blue-600 text-white rounded">Ya, Simpan</button>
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
            document.getElementById('supplierForm').submit();
        }
    </script>
</x-app-layout>