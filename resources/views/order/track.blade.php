<x-app-layout>
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h2 class="font-bold text-xl text-gray-800">Riwayat Proses</h2>
            <p class="text-sm text-gray-500">{{ $order->no_invoice }} — {{ $order->nama_pelanggan }}</p>
        </div>
    </div>
</x-slot>

<style>
    .info-card { background:#fff; border-radius:20px; border:1px solid #f1f5f9; padding:1.5rem; }
    .info-row { display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f8fafc; font-size:14px; }
    .info-row:last-child { border-bottom:none; }
    .info-label { color:#94a3b8; font-weight:600; font-size:12px; text-transform:uppercase; }
    .timeline-item { display:flex; gap:1rem; position:relative; padding-bottom:1.5rem; }
    .timeline-item:last-child { padding-bottom:0; }
    .timeline-dot { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:14px; font-weight:700; }
    .timeline-line { position:absolute; left:17px; top:36px; bottom:0; width:2px; background:#f1f5f9; }
    .timeline-item:last-child .timeline-line { display:none; }
    .timeline-content { flex:1; background:#f8fafc; border-radius:14px; padding:14px 16px; border:1px solid #f1f5f9; }

    .status-dot-Antrean    { background:#f1f5f9; color:#64748b; }
    .status-dot-Produksi   { background:#fff7ed; color:#ea580c; }
    .status-dot-Siap\ Kirim { background:#eff6ff; color:#3b82f6; }
    .status-dot-Pengiriman { background:#eef2ff; color:#4f46e5; }
    .status-dot-Pemasangan { background:#f5f3ff; color:#9333ea; }
    .status-dot-Selesai    { background:#f0fdf4; color:#16a34a; }
    .status-dot-Pending    { background:#fefce8; color:#ca8a04; }
    .status-dot-Batal      { background:#fef2f2; color:#ef4444; }
</style>

<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Info Pesanan --}}
        <div class="info-card">
            <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wide">Detail Pesanan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8">
                <div>
                    <div class="info-row"><span class="info-label">Produk</span><span class="font-semibold text-gray-800">{{ $order->nama_produk }}</span></div>
                    <div class="info-row"><span class="info-label">Bahan</span><span class="text-gray-700">{{ $order->jenis_bahan ?? '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Ukuran</span><span class="font-medium text-indigo-600">{{ $order->ukuran ?? '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Jumlah</span><span class="text-gray-700">{{ number_format($order->jumlah) }} pcs</span></div>
                    <div class="info-row"><span class="info-label">Finishing</span><span class="text-gray-700">{{ $order->finishing ?? '-' }}</span></div>
                </div>
                <div>
                    <div class="info-row"><span class="info-label">Deadline</span><span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</span></div>
                    <div class="info-row"><span class="info-label">Harga Satuan</span><span class="text-gray-700">Rp {{ number_format($order->harga_satuan ?? 0, 0, ',', '.') }}</span></div>
                    <div class="info-row"><span class="info-label">Total Harga</span><span class="font-bold text-green-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></div>
                    <div class="info-row"><span class="info-label">DP Dibayar</span><span class="text-gray-700">Rp {{ number_format($order->uang_muka ?? 0, 0, ',', '.') }}</span></div>
                    <div class="info-row"><span class="info-label">Sisa Bayar</span><span class="font-bold text-orange-500">Rp {{ number_format($order->sisa_bayar, 0, ',', '.') }}</span></div>
                </div>
            </div>
            @if($order->keterangan)
            <div class="mt-3 p-3 bg-yellow-50 border border-yellow-100 rounded-xl text-sm text-yellow-800">
                {{ $order->keterangan }}
            </div>
            @endif
        </div>

        {{-- Timeline Status --}}
        <div class="info-card">
            <h3 class="font-bold text-gray-700 mb-5 text-sm uppercase tracking-wide">Riwayat Status</h3>

            @if($statuses->count() > 0)
            <div class="space-y-0">
                @foreach($statuses as $s)
                <div class="timeline-item">
                    <div class="timeline-dot status-dot-{{ $s->status }}">
                        @switch($s->status)
                            @case('Antrean')        A @break
                            @case('Produksi')       P @break
                            @case('Siap Kirim')     SK @break
                            @case('Pengiriman')     KR @break
                            @case('Pemasangan')     PS @break
                            @case('Selesai')        SL @break
                            @case('Pending')        PD @break
                            @case('Batal')          BT @break
                            @default                - 
                        @endswitch
                    </div>
                    <div class="timeline-line"></div>
                    <div class="timeline-content">
                        <div class="flex justify-between items-start">
                            <span class="font-bold text-gray-800 text-sm">{{ $s->status }}</span>
                            <span class="text-xs text-gray-400">{{ $s->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        @if($s->catatan)
                            <p class="text-xs text-gray-500 mt-1">{{ $s->catatan }}</p>
                        @endif
                        @if($s->user)
                            <p class="text-xs text-gray-400 mt-1">oleh {{ $s->user->name }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
                <p class="text-center text-gray-400 text-sm py-8">Belum ada riwayat status.</p>
            @endif
        </div>

    </div>
</div>
</x-app-layout>