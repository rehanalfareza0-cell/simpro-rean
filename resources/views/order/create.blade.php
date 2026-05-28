<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pesanan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">No Invoice</label>
                        <input type="text" name="no_invoice" value="INV-{{ time() }}" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Produk Percetakan</label>
                            <input type="text" name="nama_produk" placeholder="Contoh: Spanduk, Baliho, Stiker" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ukuran Cetak</label>
                            <input type="text" name="ukuran" placeholder="Contoh: 3x1 meter, A3, Roll" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah (Pcs)</label>
                            <input type="number" name="jumlah" min="1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Deadline Pengerjaan</label>
                            <input type="date" name="deadline" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Awal Pesanan</label>
                        <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="Antrean">Antrean (Belum Dicetak)</option>
                            <option value="Produksi">Produksi (Sedang di Mesin Cetak)</option>
                            <option value="Siap Kirim">Siap Kirim / Selesai Cetak</option>
                        </select>
                    </div>

<div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
    <a href="{{ route('dashboard') }}"
        style="display:inline-flex;align-items:center;padding:8px 16px;background:#e5e7eb;color:#374151;border-radius:6px;font-size:14px;font-weight:500;text-decoration:none">
        Batal
    </a>
    <button type="submit"
        style="display:inline-flex;align-items:center;padding:8px 16px;background:#2563eb;color:#ffffff;border:none;border-radius:6px;font-size:14px;font-weight:500;cursor:pointer">
        Simpan
    </button>
</div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>