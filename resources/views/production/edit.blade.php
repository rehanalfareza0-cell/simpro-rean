<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('order.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Update Progress - Tim Produksi
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
            @endif

            {{-- Deadline Alert --}}
            @php
                $sisa = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($order->deadline)->startOfDay(), false);
            @endphp
            @if($sisa <= 1)
            <div class="mb-4 bg-red-50 border border-red-200 px-5 py-4 rounded-xl text-sm font-bold text-red-700 animate-pulse">
                DEADLINE {{ $sisa < 0 ? 'TERLAMBAT '.abs($sisa).' HARI' : ($sisa == 0 ? 'HARI INI!' : 'BESOK!') }}
            </div>
            @elseif($sisa <= 3)
            <div class="mb-4 bg-yellow-50 border border-yellow-200 px-5 py-4 rounded-xl text-sm font-semibold text-yellow-700">
                Deadline {{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }} ({{ $sisa }} hari lagi)
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Info Pesanan --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-xl text-sm space-y-1.5">
                    <p><strong class="text-gray-500">No Invoice:</strong> <span class="font-bold text-gray-800">{{ $order->no_invoice }}</span></p>
                    <p><strong class="text-gray-500">Pelanggan:</strong> {{ $order->nama_pelanggan }}</p>
                    <p><strong class="text-gray-500">Produk:</strong> {{ $order->nama_produk }}</p>
                    <p><strong class="text-gray-500">Ukuran:</strong> <span class="text-indigo-600 font-semibold">{{ $order->ukuran ?? '-' }}</span></p>
                    <p><strong class="text-gray-500">Jumlah:</strong> {{ number_format($order->jumlah) }} pcs</p>
                    <p><strong class="text-gray-500">Bahan:</strong> {{ $order->jenis_bahan ?? '-' }}</p>
                    <p><strong class="text-gray-500">Finishing:</strong> {{ $order->finishing ?? 'Tidak ada' }}</p>
                    <p><strong class="text-gray-500">Deadline:</strong> <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</span></p>
                    <p><strong class="text-gray-500">Status Saat Ini:</strong> <span class="font-bold text-orange-600">{{ $order->status_paling_akhir }}</span></p>
                    @if($order->keterangan)
                    <div class="mt-2 p-2.5 bg-yellow-50 border border-yellow-100 rounded-lg text-yellow-800">
                        {{ $order->keterangan }}
                    </div>
                    @endif
                </div>

                {{-- Form — pakai route yang sama dengan admin --}}
                <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alihkan Status Ke:</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="Antrean"          {{ $order->status_paling_akhir == 'Antrean'          ? 'selected' : '' }}>Antrean</option>
                            <option value="Produksi"         {{ $order->status_paling_akhir == 'Produksi'         ? 'selected' : '' }}>Produksi</option>
                            <option value="Siap Kirim"       {{ $order->status_paling_akhir == 'Siap Kirim'       ? 'selected' : '' }}>Siap Kirim</option>
                            <option value="Pengiriman"       {{ $order->status_paling_akhir == 'Pengiriman'       ? 'selected' : '' }}>Pengiriman</option>
                            <option value="Pemasangan"       {{ $order->status_paling_akhir == 'Pemasangan'       ? 'selected' : '' }}>Pemasangan</option>
                            <option value="Selesai Dipasang" {{ $order->status_paling_akhir == 'Selesai Dipasang' ? 'selected' : '' }}>Selesai Dipasang</option>
                            <option value="Diterima"         {{ $order->status_paling_akhir == 'Diterima'         ? 'selected' : '' }}>Diterima</option>
                            <option value="Selesai"          {{ $order->status_paling_akhir == 'Selesai'          ? 'selected' : '' }}>Selesai</option>
                            <option value="Batal"            {{ $order->status_paling_akhir == 'Batal'            ? 'selected' : '' }}>Batal / Cancel</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catatan (opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan perubahan status..."
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                        <a href="{{ route('order.index') }}"
                            style="display:inline-flex;align-items:center;padding:8px 16px;background:#e5e7eb;color:#374151;border-radius:6px;font-size:14px;font-weight:500;text-decoration:none">
                            Kembali
                        </a>
                        <button type="submit"
                            style="display:inline-flex;align-items:center;padding:8px 16px;background:#2563eb;color:#ffffff;border:none;border-radius:6px;font-size:14px;font-weight:500;cursor:pointer">
                            Simpan
                        </button>
                    </div>
                </form>

                <div class="pt-3">
                    <a href="{{ route('order.track', $order->id) }}"
                       class="text-sm text-indigo-600 hover:underline">
                        Riwayat Status
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
