<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Logistik & Distribusi (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4 p-4 bg-purple-50 rounded-md text-sm text-purple-900 space-y-1">
                    <p><strong>Pelanggan:</strong> {{ $order->nama_pelanggan }}</p>
                    <p><strong>Item Cetak:</strong> {{ $order->nama_produk }}</p>
                    <p><strong>Status Saat Ini:</strong> <span class="font-bold text-red-600">{{ $order->status_paling_akhir }}</span></p>
                </div>

                <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alihkan Status Logistik Ke:</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="Antrean"          {{ $order->status_paling_akhir == 'Antrean'          ? 'selected' : '' }}>Antrean</option>
                            <option value="Produksi"         {{ $order->status_paling_akhir == 'Produksi'         ? 'selected' : '' }}>Produksi</option>
                            <option value="Siap Kirim"       {{ $order->status_paling_akhir == 'Siap Kirim'       ? 'selected' : '' }}>Siap Kirim</option>
                            <option value="Pengiriman"       {{ $order->status_paling_akhir == 'Pengiriman'       ? 'selected' : '' }}>Pengiriman</option>
                            <option value="Pemasangan"       {{ $order->status_paling_akhir == 'Pemasangan'       ? 'selected' : '' }}>Pemasangan</option>
                            <option value="Selesai Dipasang" {{ $order->status_paling_akhir == 'Selesai Dipasang' ? 'selected' : '' }}>Selesai Dipasang</option>
                            <option value="Diterima"         {{ $order->status_paling_akhir == 'Diterima'         ? 'selected' : '' }}>Diterima</option>
                            <option value="Selesai"          {{ $order->status_paling_akhir == 'Selesai'          ? 'selected' : '' }}>Selesai</option>
                            <option value="Pending"          {{ $order->status_paling_akhir == 'Pending'          ? 'selected' : '' }}>Pending</option>
                            <option value="Batal"            {{ $order->status_paling_akhir == 'Batal'            ? 'selected' : '' }}>Batal / Cancel</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catatan (opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan perubahan status..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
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