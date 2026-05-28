<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Pesanan – SIMPRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .dk {
            --bg-base: #0f1117;
            --bg-card: #13151f;
            --bg-hover: #1a1c29;
            --bg-active: #1e2130;
            --border: #2a2d3a;
            --border-2: #374151;
            --text-1: #e2e4ef;
            --text-2: #c4c8dc;
            --text-3: #9ca3af;
            --text-4: #6b7280;
            --text-5: #4b5563;
            --accent: #6366f1;
            --accent-h: #4f46e5;
        }
        body.dk { background: var(--bg-base); color: var(--text-3); }
        body.lk {
            --bg-base: #f8fafc;
            --bg-card: #ffffff;
            --bg-hover: #f1f5f9;
            --bg-active: #e2e8f0;
            --border: #e2e8f0;
            --border-2: #cbd5e1;
            --text-1: #0f172a;
            --text-2: #1e293b;
            --text-3: #475569;
            --text-4: #64748b;
            --text-5: #94a3b8;
            --accent: #6366f1;
            --accent-h: #4f46e5;
        }
        body.lk { background: var(--bg-base); color: var(--text-3); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        .shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 240px;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 30;
        }
        .sb-logo {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }
        .sb-logo-icon {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .sb-logo-icon i { color: #fff; font-size: 20px; }
        .sb-logo-text { font-size: 14px; font-weight: 600; color: var(--text-1); }
        .sb-logo-sub { font-size: 11px; color: var(--text-4); }
        .sb-section {
            padding: 16px 20px 6px;
            font-size: 10px;
            color: var(--text-5);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .sb-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-size: 13px;
            color: var(--text-3);
            text-decoration: none;
            border-left: 2px solid transparent;
            transition: all 0.15s;
            cursor: pointer;
        }
        .sb-item:hover { color: var(--text-1); background: var(--bg-hover); }
        .sb-item.active { color: var(--accent); background: var(--bg-active); border-left-color: var(--accent); }
        .sb-item i { font-size: 18px; }
        .sb-badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            border-radius: 999px;
            padding: 1px 7px;
        }
        .sb-bottom { margin-top: auto; border-top: 1px solid var(--border); padding: 12px 0 0; }
        .contact-card {
            background: var(--bg-base);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            margin: 8px 12px 4px;
        }
        .contact-title { font-size: 10px; color: var(--text-5); text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 8px; }
        .contact-item { display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 12px; color: var(--text-3); }
        .contact-item i { font-size: 14px; color: var(--accent); }
        .theme-row { display: flex; align-items: center; gap: 10px; padding: 10px 20px; cursor: pointer; }
        .toggle-track { width: 36px; height: 20px; background: var(--border-2); border-radius: 999px; position: relative; transition: background 0.2s; }
        .toggle-thumb { width: 16px; height: 16px; background: #fff; border-radius: 50%; position: absolute; top: 2px; left: 2px; transition: left 0.2s; }
        .toggle-track.on { background: var(--accent); }
        .toggle-track.on .toggle-thumb { left: 18px; }
        .sb-logout { color: #ef4444 !important; }
        .sb-logout i { color: #ef4444 !important; }
        .main { flex: 1; margin-left: 240px; padding: 28px; min-height: 100vh; background: var(--bg-base); }
        .top-bar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px; }
        .page-title { font-size: 20px; font-weight: 600; color: var(--text-1); }
        .page-sub { font-size: 13px; color: var(--text-4); margin-top: 4px; }
        .top-right { display: flex; align-items: center; gap: 12px; }
        .role-badge { font-size: 12px; background: var(--bg-active); color: var(--accent); border: 1px solid var(--border); padding: 4px 12px; border-radius: 999px; }
        .avatar { width: 36px; height: 36px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; color: #fff; }
        .btn-add { display: inline-flex; align-items: center; gap: 8px; background: var(--accent); color: #fff; border: none; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; transition: background 0.15s; }
        .btn-add:hover { background: var(--accent-h); }
        .table-wrap { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; margin-bottom: 28px; }
        .tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
        .tbl thead tr { background: var(--bg-base); border-bottom: 1px solid var(--border); }
        .tbl th { padding: 12px 16px; text-align: left; color: var(--text-5); font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.07em; }
        .tbl td { padding: 12px 16px; color: var(--text-3); border-bottom: 1px solid var(--border); }
        .tbl tr:last-child td { border-bottom: none; }
        .tbl tbody tr:hover td { background: var(--bg-hover); }
        .td-inv { font-weight: 600; color: var(--text-1) !important; }
        .td-name { color: var(--text-2) !important; }
        .pill { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 500; }
        .p-green { background: #0a2a16; color: #4ade80; border: 1px solid #14532d; }
        .p-yellow { background: #2a1f06; color: #fbbf24; border: 1px solid #713f12; }
        .p-red { background: #2a0a0a; color: #f87171; border: 1px solid #7f1d1d; }
        .p-blue { background: #0a1a2a; color: #60a5fa; border: 1px solid #1e3a5f; }
        .p-purple { background: #1a0a2a; color: #a78bfa; border: 1px solid #4c1d95; }
        .p-gray { background: var(--bg-active); color: var(--text-4); border: 1px solid var(--border); }
        body.lk .p-green { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        body.lk .p-yellow { background: #fefce8; color: #ca8a04; border: 1px solid #fde047; }
        body.lk .p-red { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        body.lk .p-blue { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        body.lk .p-purple { background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe; }
        .act-btn { background: transparent; border: 1px solid var(--border); color: var(--text-4); padding: 5px 12px; border-radius: 8px; font-size: 12px; cursor: pointer; transition: all 0.15s; text-decoration: none; }
        .act-btn:hover { border-color: var(--accent); color: var(--accent); }
        .deadline-kritis { color: #f87171 !important; }
        .deadline-warn { color: #fbbf24 !important; }
        .flash { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .flash-success { background: #0a2a16; color: #4ade80; border: 1px solid #14532d; }
        .flash-error { background: #2a0a0a; color: #f87171; border: 1px solid #7f1d1d; }
        body.lk .flash-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        body.lk .flash-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        @media(max-width:768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
        }
    </style>
</head>

<body class="dk" id="body">
<div class="shell">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-icon">
                <img src="{{ asset('images/dashboard.png') }}" alt="Logo"
                    style="width:36px;height:36px;border-radius:10px;object-fit:cover"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <i class="ti ti-printer" style="display:none;color:#fff;font-size:20px"></i>
            </div>
            <div>
                <div class="sb-logo-text">SIMPRO</div>
                <div class="sb-logo-sub">Monitoring Percetakan</div>
            </div>
        </div>

        <div class="sb-section">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="sb-item">
            <i class="ti ti-layout-dashboard"></i> Dashboard
        </a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('order.create') }}" class="sb-item">
                <i class="ti ti-plus"></i> Tambah Pesanan
            </a>
        @endif
        <a href="{{ route('order.index') }}" class="sb-item active">
            <i class="ti ti-clipboard-list"></i> Semua Pesanan
            <span class="sb-badge">{{ $orders->total() }}</span>
        </a>
        <a href="{{ route('rekap.index') }}" class="sb-item">
            <i class="ti ti-chart-bar"></i> Rekap Bulanan
        </a>

        @if (auth()->user()->role === 'admin')
            <div class="sb-section">Admin</div>
            <a href="{{ route('akun.index') }}" class="sb-item">
                <i class="ti ti-users"></i> Kelola Akun
            </a>
        @endif

        <div class="sb-bottom">
            <div class="contact-card">
                <div class="contact-title">Kontak Admin</div>
                <div class="contact-item"><i class="ti ti-phone"></i> 082272893519</div>
                <div class="contact-item"><i class="ti ti-brand-whatsapp"></i> 081276641292</div>
                <div class="contact-item"><i class="ti ti-mail"></i> admin@cetak.id</div>
            </div>
            <div class="theme-row" onclick="toggleTheme()">
                <i class="ti ti-moon" id="theme-icon" style="font-size:16px;color:var(--text-3)"></i>
                <span style="font-size:13px;color:var(--text-3);flex:1" id="theme-label">Mode Gelap</span>
                <div class="toggle-track on" id="toggle"><div class="toggle-thumb"></div></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-item sb-logout"
                    style="width:100%;border:none;background:transparent;cursor:pointer;text-align:left">
                    <i class="ti ti-logout"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    {{-- MAIN --}}
    <div class="main">

        @if (session('success'))
            <div class="flash flash-success"><i class="ti ti-circle-check" style="font-size:18px"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash flash-error"><i class="ti ti-alert-circle" style="font-size:18px"></i> {{ session('error') }}</div>
        @endif

        <div class="top-bar">
            <div>
                <div class="page-title">Semua Pesanan</div>
                <div class="page-sub">Daftar seluruh pesanan — {{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
            <div class="top-right">
                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('order.create') }}" class="btn-add">
                        <i class="ti ti-plus" style="font-size:16px"></i> Tambah Pesanan
                    </a>
                @endif
            </div>
        </div>

        {{-- Legend --}}
        <div style="display:flex;gap:16px;margin-bottom:20px;flex-wrap:wrap">
            <span style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-4)">
                <span style="width:10px;height:10px;border-radius:2px;background:#f87171;display:inline-block"></span>
                Kritis (H-1 atau lewat)
            </span>
            <span style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-4)">
                <span style="width:10px;height:10px;border-radius:2px;background:#fbbf24;display:inline-block"></span>
                Peringatan (H-3)
            </span>
        </div>

        {{-- Filter --}}
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:16px 18px;margin-bottom:20px">
            <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end">
                <div style="flex:1;min-width:200px">
                    <label style="display:block;font-size:11px;color:var(--text-5);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:5px">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="No. invoice / pelanggan..."
                        style="width:100%;background:var(--bg-base);border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text-1);outline:none">
                </div>
                <div style="min-width:140px">
                    <label style="display:block;font-size:11px;color:var(--text-5);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:5px">Status</label>
                    <select name="status"
                        style="width:100%;background:var(--bg-base);border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text-1);outline:none">
                        <option value="">Semua Status</option>
                        @foreach (['Antrean', 'Produksi', 'Siap Kirim', 'Pengiriman', 'Pemasangan', 'Selesai', 'Pending', 'Batal'] as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    style="background:var(--accent);color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:13px;cursor:pointer">
                    <i class="ti ti-search" style="font-size:14px"></i> Cari
                </button>
                <a href="{{ route('order.index') }}"
                    style="color:var(--text-4);font-size:13px;padding:9px 4px;text-decoration:none">Reset</a>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>No Invoice</th>
                        <th>Pemesan</th>
                        <th>Produk / Ukuran / Jml</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $sisa = \Carbon\Carbon::now()->startOfDay()
                                ->diffInDays(\Carbon\Carbon::parse($order->deadline)->startOfDay(), false);
                            $badges = [
                                'Antrean'    => 'p-gray',
                                'Produksi'   => 'p-purple',
                                'Siap Kirim' => 'p-blue',
                                'Pengiriman' => 'p-blue',
                                'Pemasangan' => 'p-purple',
                                'Selesai'    => 'p-green',
                                'Pending'    => 'p-yellow',
                                'Batal'      => 'p-red',
                            ];
                            $bc = $badges[$order->status_paling_akhir] ?? 'p-gray';
                        @endphp
                        <tr>
                            <td class="td-inv">{{ $order->no_invoice }}</td>
                            <td class="td-name">{{ $order->nama_pelanggan }}</td>
                            <td>
                                <span style="color:var(--text-2);font-weight:500">{{ $order->nama_produk }}</span><br>
                                <span style="font-size:11px;color:var(--accent)">{{ $order->ukuran ?? '-' }}</span>
                                <span style="font-size:11px;color:var(--text-5)"> · {{ number_format($order->jumlah) }} pcs</span>
                            </td>
                            <td>
                                <span style="color:var(--text-2)">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</span><br>
                                @if (!in_array($order->status_paling_akhir, ['Selesai', 'Batal']))
                                    @if ($sisa < 0)
                                        <span class="deadline-kritis" style="font-size:11px">⚡ Terlambat {{ abs($sisa) }}h</span>
                                    @elseif($sisa == 0)
                                        <span class="deadline-kritis" style="font-size:11px">🔥 Hari ini!</span>
                                    @elseif($sisa <= 3)
                                        <span class="deadline-warn" style="font-size:11px">⚠ {{ $sisa }} hari lagi</span>
                                    @else
                                        <span style="font-size:11px;color:var(--text-5)">{{ $sisa }} hari lagi</span>
                                    @endif
                                @endif
                            </td>
                            <td><span class="pill {{ $bc }}">{{ $order->status_paling_akhir }}</span></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap">
                                    <a href="{{ route('order.track', $order->id) }}" class="act-btn">Riwayat</a>
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('order.manage', $order->id) }}" class="act-btn"
                                            style="border-color:var(--accent);color:var(--accent)">Kelola</a>
                                    @elseif(in_array(auth()->user()->role, ['produksi', 'logistik']))
                                        @if (in_array($order->status_paling_akhir, ['Antrean', 'Produksi', 'Siap Kirim']))
                                            <a href="{{ route('production.edit', $order->id) }}" class="act-btn"
                                                style="border-color:#f97316;color:#f97316">Update</a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:48px;color:var(--text-5)">
                                <i class="ti ti-inbox" style="font-size:32px;display:block;margin-bottom:8px"></i>
                                Belum ada pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div style="margin-bottom:28px">{{ $orders->links() }}</div>
        @endif

    </div>
</div>

<script>
    function toggleTheme() {
        var b = document.getElementById('body');
        var t = document.getElementById('toggle');
        var icon = document.getElementById('theme-icon');
        var label = document.getElementById('theme-label');
        if (b.classList.contains('dk')) {
            b.classList.replace('dk', 'lk');
            t.classList.remove('on');
            icon.className = 'ti ti-sun';
            label.textContent = 'Mode Terang';
        } else {
            b.classList.replace('lk', 'dk');
            t.classList.add('on');
            icon.className = 'ti ti-moon';
            label.textContent = 'Mode Gelap';
        }
        localStorage.setItem('theme', b.classList.contains('dk') ? 'dk' : 'lk');
    }
    (function () {
        var t = localStorage.getItem('theme');
        if (t === 'lk') {
            var b = document.getElementById('body');
            b.classList.replace('dk', 'lk');
            var tog = document.getElementById('toggle');
            if (tog) tog.classList.remove('on');
            var ic = document.getElementById('theme-icon');
            if (ic) ic.className = 'ti ti-sun';
            var lb = document.getElementById('theme-label');
            if (lb) lb.textContent = 'Mode Terang';
        }
    })();
</script>
</body>
</html>
