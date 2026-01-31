<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Supplier
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">

                {{-- ALERT GLOBAL --}}
                @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    Periksa kembali data yang kamu isi.
                </div>
                @endif

                <form id="editForm"
                    method="POST"
                    action="{{ route('supplier.update', $supplier->id) }}"
                    class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- NO SUPPLIER --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">
                            No Supplier <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="supplier_no"
                            value="{{ old('supplier_no', $supplier->supplier_no) }}"
                            class="mt-1 w-full rounded border
                            @error('supplier_no') border-red-500 @enderror
                            dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">

                        @error('supplier_no')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA PIC --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">
                            Nama PIC <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_pic"
                            value="{{ old('nama_pic', $supplier->nama_pic) }}"
                            class="mt-1 w-full rounded border
                            @error('nama_pic') border-red-500 @enderror
                            dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">

                        @error('nama_pic')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div>
                        <label class="block text-sm font-medium dark:text-gray-200">
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat" rows="3"
                            class="mt-1 w-full rounded border
                            @error('alamat') border-red-500 @enderror
                            dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">{{ old('alamat', $supplier->alamat) }}</textarea>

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

                        <button type="button"
                            onclick="openConfirm()"
                            class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="confirmModal"
        class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-full max-w-sm">
            <h3 class="font-semibold text-lg mb-2">Konfirmasi Update</h3>
            <p class="text-gray-600 mb-4">
                Apakah kamu yakin ingin menyimpan perubahan supplier ini?
            </p>

            <div class="flex justify-end gap-2">
                <button onclick="closeConfirm()"
                    class="px-4 py-2 bg-gray-300 rounded">
                    Batal
                </button>
                <button onclick="submitForm()"
                    class="px-4 py-2 bg-yellow-500 text-white rounded">
                    Ya, Update
                </button>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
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
            document.getElementById('editForm').submit();
        }
    </script>
</x-app-layout>