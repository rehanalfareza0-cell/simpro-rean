<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🔧 Update Progress Workshop - Tim Produksi
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
            @endif

            {{-- Deadline Alert --}}
            @php
                $sisa = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($order->deadline)->startOfDay(), false);
            @endphp
            @if($sisa <= 1)
            <div class="mb-4 bg-red-50 border border-red-200 px-5 py-4 rounded-xl text-sm font-bold text-red-700 animate-pulse">
                🔥 DEADLINE {{ $sisa < 0 ? 'TERLAMBAT '.abs($sisa).' HARI' : ($sisa == 0 ? 'HARI INI!' : 'BESOK!') }}
            </div>
            @elseif($sisa <= 3)
            <div class="mb-4 bg-yellow-50 border border-yellow-200 px-5 py-4 rounded-xl text-sm font-semibold text-yellow-700">
                ⚠️ Deadline {{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }} ({{ $sisa }} hari lagi)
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
                    @if($order->keterangan)
                    <div class="mt-2 p-2.5 bg-yellow-50 border border-yellow-100 rounded-lg text-yellow-800">
                        📝 {{ $order->keterangan }}
                    </div>
                    @endif
                </div>

                {{-- Form Update Produksi --}}
                <form action="{{ route('production.update', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Tahap Produksi</label>
                        <select name="status_produksi"
                                class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">
                            <option value="Antrean"  {{ $production->status_produksi == 'Antrean'  ? 'selected' : '' }}>1. Antrean Workshop</option>
                            <option value="Cetak"    {{ $production->status_produksi == 'Cetak'    ? 'selected' : '' }}>2. Proses Cetak / Mesin</option>
                            <option value="Finishing"{{ $production->status_produksi == 'Finishing'? 'selected' : '' }}>3. Finishing (Potong / Mata Ayam / Bingkai)</option>
                            <option value="Selesai"  {{ $production->status_produksi == 'Selesai'  ? 'selected' : '' }}>4. Selesai Produksi (Siap Kirim)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Produksi (Opsional)</label>
                        <textarea name="catatan_produksi" rows="3"
                                  placeholder="Contoh: Mesin overheat, bahan habis, dsb..."
                                  class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm">{{ $production->catatan_produksi }}</textarea>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <a href="{{ route('order.track', $order->id) }}"
                           class="text-sm text-indigo-600 hover:underline">
                            📋 Riwayat Status
                        </a>
                        <div class="flex gap-3">
                            <a href="{{ route('dashboard') }}"
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
                                Kembali
                            </a>
                            <button type="submit"
                                    class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition">
                                🔧 Perbarui Status
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>