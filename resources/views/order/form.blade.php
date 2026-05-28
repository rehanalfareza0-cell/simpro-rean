<x-app-layout>
<x-slot name="header">
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200">
            {{ isset($order) ? '✏️ Edit Pesanan' : '➕ Tambah Pesanan Baru' }}
        </h2>
    </div>
</x-slot>

<style>
    .form-card { background:#fff; border-radius:20px; padding:2rem; border:1px solid #f1f5f9; }
    .form-section-title { font-size:13px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.06em; padding-bottom:10px; border-bottom:2px solid #f1f5f9; margin-bottom:1.25rem; }
    .field-group { margin-bottom:1rem; }
    .field-label { display:block; font-size:12px; font-weight:600; color:#64748b; margin-bottom:5px; text-transform:uppercase; letter-spacing:0.04em; }
    .field-input { width:100%; border:1.5px solid #e2e8f0; border-radius:12px; padding:10px 14px; font-size:14px; background:#f8fafc; outline:none; transition: all 0.15s; color:#1e293b; }
    .field-input:focus { border-color:#6366f1; background:#fff; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
    .field-input::placeholder { color:#94a3b8; }
    .btn-primary { background:#6366f1; color:#fff; border:none; padding:12px 28px; border-radius:14px; font-size:15px; font-weight:700; cursor:pointer; transition:all 0.15s; width:100%; }
    .btn-primary:hover { background:#4f46e5; transform:translateY(-1px); box-shadow:0 6px 20px rgba(99,102,241,0.35); }
    .error-msg { color:#ef4444; font-size:11px; margin-top:3px; display:block; }
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; }
    @media(max-width:640px) { .grid-2,.grid-3 { grid-template-columns:1fr; } }
</style>

<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl text-sm">
            <strong class="block mb-1">⚠️ Ada kesalahan:</strong>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ isset($order) ? route('order.update', $order->id) : route('order.store') }}">
            @csrf
            @if(isset($order)) @method('PUT') @endif

            {{-- INFO DASAR --}}
            <div class="form-card mb-4">
                <p class="form-section-title">📋 Informasi Pesanan</p>

                <div class="grid-2">
                    <div class="field-group">
                        <label class="field-label">No. Invoice <span class="text-red-400">*</span></label>
                        <input type="text" name="no_invoice" value="{{ old('no_invoice', $order->no_invoice ?? '') }}"
                               placeholder="INV-2024-001" class="field-input" required>
                        @error('no_invoice') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nama Pelanggan <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $order->nama_pelanggan ?? '') }}"
                               placeholder="Nama pelanggan..." class="field-input" required>
                        @error('nama_pelanggan') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">No. Telepon Pelanggan</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $order->telepon ?? '') }}"
                           placeholder="08xx-xxxx-xxxx" class="field-input">
                </div>
            </div>

            {{-- DETAIL PRODUK --}}
            <div class="form-card mb-4">
                <p class="form-section-title">🖨️ Detail Produk</p>

                <div class="grid-2">
                    <div class="field-group">
                        <label class="field-label">Nama Produk <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk', $order->nama_produk ?? '') }}"
                               placeholder="Banner, Spanduk, Sticker..." class="field-input" required>
                        @error('nama_produk') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label">Jenis Bahan</label>
                        <select name="jenis_bahan" class="field-input">
                            <option value="">Pilih Bahan...</option>
                            @foreach(['Flexi Korea','Flexi China','Albatros','Mmt','Vinyl','Luster','Canvas','Sticker Vinyl','Sticker Kertas','Acp','Acrylic'] as $b)
                                <option value="{{ $b }}" {{ old('jenis_bahan', $order->jenis_bahan ?? '') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="field-group">
                        <label class="field-label">Ukuran Cetak <span class="text-red-400">*</span></label>
                        <input type="text" name="ukuran" value="{{ old('ukuran', $order->ukuran ?? '') }}"
                               placeholder="3x1m, A3, dll" class="field-input" required>
                        @error('ukuran') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label">Jumlah (pcs) <span class="text-red-400">*</span></label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', $order->jumlah ?? '') }}"
                               placeholder="1" min="1" class="field-input" required>
                        @error('jumlah') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label">Finishing</label>
                        <select name="finishing" class="field-input">
                            <option value="">Tidak ada</option>
                            @foreach(['Laminasi Doff','Laminasi Gloss','Cutting','Kerat','Mata Ayam','Paku Sekrup','Rangka Hollow'] as $f)
                                <option value="{{ $f }}" {{ old('finishing', $order->finishing ?? '') == $f ? 'selected' : '' }}>{{ $f }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">Keterangan / Catatan Desain</label>
                    <textarea name="keterangan" rows="3" placeholder="Catatan khusus untuk tim produksi..."
                              class="field-input resize-none">{{ old('keterangan', $order->keterangan ?? '') }}</textarea>
                </div>
            </div>

            {{-- HARGA & JADWAL --}}
            <div class="form-card mb-6">
                <p class="form-section-title">💰 Harga & Jadwal</p>

                <div class="grid-3">
                    <div class="field-group">
                        <label class="field-label">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" value="{{ old('harga_satuan', $order->harga_satuan ?? '') }}"
                               placeholder="0" min="0" class="field-input">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Uang Muka (DP)</label>
                        <input type="number" name="uang_muka" value="{{ old('uang_muka', $order->uang_muka ?? '') }}"
                               placeholder="0" min="0" class="field-input">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', isset($order) ? \Carbon\Carbon::parse($order->tanggal_masuk)->format('Y-m-d') : date('Y-m-d')) }}"
                               class="field-input">
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field-group">
                        <label class="field-label">Deadline <span class="text-red-400">*</span></label>
                        <input type="date" name="deadline" value="{{ old('deadline', isset($order) ? \Carbon\Carbon::parse($order->deadline)->format('Y-m-d') : '') }}"
                               class="field-input" required>
                        @error('deadline') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label">Status Awal</label>
                        <select name="status" class="field-input">
                            @foreach(['Antrean','Produksi','Siap Kirim','Pengiriman','Pemasangan','Selesai','Pending','Batal'] as $s)
                                <option value="{{ $s }}" {{ old('status', $order->status_paling_akhir ?? 'Antrean') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary">
                {{ isset($order) ? '💾 Simpan Perubahan' : '🚀 Buat Pesanan' }}
            </button>
        </form>
    </div>
</div>
</x-app-layout>