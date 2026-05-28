<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan – SIMPRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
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
        .sb-logo { padding: 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--border); }
        .sb-logo-icon { width: 36px; height: 36px; background: var(--accent); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .sb-logo-icon i { color: #fff; font-size: 20px; }
        .sb-logo-text { font-size: 14px; font-weight: 600; color: var(--text-1); }
        .sb-logo-sub { font-size: 11px; color: var(--text-4); }
        .sb-section { padding: 16px 20px 6px; font-size: 10px; color: var(--text-5); text-transform: uppercase; letter-spacing: 0.08em; }
        .sb-item { display: flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 13px; color: var(--text-3); text-decoration: none; border-left: 2px solid transparent; transition: all 0.15s; cursor: pointer; }
        .sb-item:hover { color: var(--text-1); background: var(--bg-hover); }
        .sb-item.active { color: var(--accent); background: var(--bg-active); border-left-color: var(--accent); }
        .sb-item i { font-size: 18px; }
        .sb-badge { margin-left: auto; background: #ef4444; color: #fff; font-size: 10px; border-radius: 999px; padding: 1px 7px; }
        .sb-bottom { margin-top: auto; border-top: 1px solid var(--border); padding: 12px 0 0; }
        .contact-card { background: var(--bg-base); border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; margin: 8px 12px 4px; }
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
        .pill { display: inline-flex; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 500; }
        .p-green { background: #0a2a16; color: #4ade80; border: 1px solid #14532d; }
        .p-red { background: #2a0a0a; color: #f87171; border: 1px solid #7f1d1d; }
        body.lk .p-green { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        body.lk .p-red { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .recap-wrap { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .recap-month { border-bottom: 1px solid var(--border); }
        .recap-month:last-child { border-bottom: none; }
        .recap-month-header { padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
        .recap-month-title { font-size: 14px; font-weight: 500; color: var(--text-1); display: flex; align-items: center; gap: 10px; }
        .recap-month-title i { color: var(--accent); font-size: 16px; }
        .recap-pills { display: flex; gap: 8px; }
        .recap-rows { display: none; }
        .recap-rows.open { display: block; }
        .recap-head-row, .recap-data-row {
            display: grid;
            grid-template-columns: 130px 1fr 1fr 120px 100px;
            padding: 9px 18px;
            font-size: 12px;
        }
        .recap-head-row { background: var(--bg-base); border-top: 1px solid var(--border); color: var(--text-5); font-size: 10px; text-transform: uppercase; letter-spacing: 0.07em; }
        .recap-data-row { border-top: 1px solid var(--border); color: var(--text-3); }
        .recap-data-row:hover { background: var(--bg-hover); }
        .recap-inv { color: var(--text-1); font-weight: 500; }
        .rekap-toggle { cursor: pointer; color: var(--text-4); font-size: 14px; transition: transform 0.2s; }
        .rekap-toggle.open { transform: rotate(180deg); }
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
        <a href="{{ route('order.index') }}" class="sb-item">
            <i class="ti ti-clipboard-list"></i> Semua Pesanan
        </a>
        <a href="{{ route('rekap.index') }}" class="sb-item active">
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
                <div class="contact-item"><i class="ti ti-phone"></i> 0822-7289-3519</div>
                <div class="contact-item"><i class="ti ti-brand-whatsapp"></i> 0812-7664-1292</div>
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

        <div class="top-bar">
            <div>
                <div class="page-title">Rekap Bulanan</div>
                <div class="page-sub">Riwayat pesanan selesai & dibatalkan per bulan</div>
            </div>
            <div class="top-right">
                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </div>

        <div class="recap-wrap">
            @forelse($rekapBulanan as $bulan => $data)
                @php
                    $jmlSelesai = collect($data['pesanan'])->where('status_paling_akhir', 'Selesai')->count();
                    $jmlBatal   = collect($data['pesanan'])->where('status_paling_akhir', 'Batal')->count();
                @endphp
                <div class="recap-month">
                    <div class="recap-month-header" onclick="toggleRekap('rekap-{{ $loop->index }}', this)">
                        <div class="recap-month-title">
                            <i class="ti ti-calendar"></i>
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->isoFormat('MMMM YYYY') }}
                        </div>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="recap-pills">
                                <span class="pill p-green">{{ $jmlSelesai }} selesai</span>
                                <span class="pill p-red">{{ $jmlBatal }} batal</span>
                            </div>
                            <i class="ti ti-chevron-down rekap-toggle" style="font-size:16px;color:var(--text-4)"></i>
                        </div>
                    </div>
                    <div class="recap-rows" id="rekap-{{ $loop->index }}">
                        <div class="recap-head-row">
                            <div>No Invoice</div>
                            <div>Pemesan</div>
                            <div>Produk</div>
                            <div>Tanggal Selesai</div>
                            <div>Status</div>
                        </div>
                        @foreach ($data['pesanan'] as $p)
                            <div class="recap-data-row">
                                <div class="recap-inv">{{ $p->no_invoice }}</div>
                                <div>{{ $p->nama_pelanggan }}</div>
                                <div>{{ $p->nama_produk }} {{ $p->ukuran ? '(' . $p->ukuran . ')' : '' }}</div>
                                <div>{{ \Carbon\Carbon::parse($p->updated_at)->format('d M Y') }}</div>
                                <div>
                                    <span class="pill {{ $p->status_paling_akhir === 'Selesai' ? 'p-green' : 'p-red' }}">
                                        {{ $p->status_paling_akhir }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div style="padding:48px;text-align:center;color:var(--text-5);font-size:13px">
                    <i class="ti ti-calendar-off" style="font-size:32px;display:block;margin-bottom:8px"></i>
                    Belum ada riwayat pesanan selesai atau dibatalkan.
                </div>
            @endforelse
        </div>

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

    function toggleRekap(id, header) {
        var el = document.getElementById(id);
        var arrow = header.querySelector('.rekap-toggle');
        if (el.classList.contains('open')) {
            el.classList.remove('open');
            arrow.classList.remove('open');
        } else {
            el.classList.add('open');
            arrow.classList.add('open');
        }
    }
</script>
</body>
</html>
