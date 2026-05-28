<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – SIMPRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .dk {
            --bg-base:#0f1117;--bg-card:#13151f;--bg-hover:#1a1c29;--bg-active:#1e2130;
            --border:#2a2d3a;--border-2:#374151;
            --text-1:#e2e4ef;--text-2:#c4c8dc;--text-3:#9ca3af;--text-4:#6b7280;--text-5:#4b5563;
            --accent:#6366f1;--accent-h:#4f46e5;
        }
        body.dk{background:var(--bg-base);color:var(--text-3);}
        body.lk{
            --bg-base:#f8fafc;--bg-card:#ffffff;--bg-hover:#f1f5f9;--bg-active:#e2e8f0;
            --border:#e2e8f0;--border-2:#cbd5e1;
            --text-1:#0f172a;--text-2:#1e293b;--text-3:#475569;--text-4:#64748b;--text-5:#94a3b8;
            --accent:#6366f1;--accent-h:#4f46e5;
        }
        body.lk{background:var(--bg-base);color:var(--text-3);}
        *{box-sizing:border-box;margin:0;padding:0;}
        .shell{display:flex;min-height:100vh;}

        /* ── Sidebar ── */
        .sidebar{width:240px;background:var(--bg-card);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:30;}
        .sb-logo{padding:20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--border);}
        .sb-logo-icon{width:36px;height:36px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;}
        .sb-logo-icon i{color:#fff;font-size:20px;}
        .sb-logo-text{font-size:14px;font-weight:600;color:var(--text-1);}
        .sb-logo-sub{font-size:11px;color:var(--text-4);}
        .sb-section{padding:16px 20px 6px;font-size:10px;color:var(--text-5);text-transform:uppercase;letter-spacing:.08em;}
        .sb-item{display:flex;align-items:center;gap:10px;padding:10px 20px;font-size:13px;color:var(--text-3);text-decoration:none;border-left:2px solid transparent;transition:all .15s;cursor:pointer;}
        .sb-item:hover{color:var(--text-1);background:var(--bg-hover);}
        .sb-item.active{color:var(--accent);background:var(--bg-active);border-left-color:var(--accent);}
        .sb-item i{font-size:18px;}
        .sb-bottom{margin-top:auto;border-top:1px solid var(--border);padding:12px 0 0;}
        .contact-card{background:var(--bg-base);border:1px solid var(--border);border-radius:10px;padding:12px 14px;margin:8px 12px 4px;}
        .contact-title{font-size:10px;color:var(--text-5);text-transform:uppercase;letter-spacing:.07em;margin-bottom:8px;}
        .contact-item{display:flex;align-items:center;gap:8px;padding:4px 0;font-size:12px;color:var(--text-3);}
        .contact-item i{font-size:14px;color:var(--accent);}
        .theme-row{display:flex;align-items:center;gap:10px;padding:10px 20px;cursor:pointer;}
        .toggle-track{width:36px;height:20px;background:var(--border-2);border-radius:999px;position:relative;transition:background .2s;}
        .toggle-thumb{width:16px;height:16px;background:#fff;border-radius:50%;position:absolute;top:2px;left:2px;transition:left .2s;}
        .toggle-track.on{background:var(--accent);}
        .toggle-track.on .toggle-thumb{left:18px;}
        .sb-logout{color:#ef4444!important;}
        .sb-logout i{color:#ef4444!important;}

        /* ── Main ── */
        .main{flex:1;margin-left:240px;padding:28px;min-height:100vh;background:var(--bg-base);}
        .top-bar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;}
        .page-title{font-size:18px;font-weight:600;color:var(--text-1);line-height:1.3;}
        .page-sub{font-size:12px;color:var(--text-4);margin-top:3px;}
        .top-right{display:flex;align-items:center;gap:10px;flex-shrink:0;}
        .role-badge{font-size:11px;background:var(--bg-active);color:var(--accent);border:1px solid var(--border);padding:3px 10px;border-radius:999px;}
        .avatar{width:34px;height:34px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#fff;}
        .btn-add{display:inline-flex;align-items:center;gap:7px;background:var(--accent);color:#fff;border:none;padding:8px 16px;border-radius:9px;font-size:12px;font-weight:500;cursor:pointer;text-decoration:none;transition:background .15s;}
        .btn-add:hover{background:var(--accent-h);}

        /* ── Stat cards ── */
        .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
        .stat-card{background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:16px;transition:border-color .15s,transform .15s;aspect-ratio:1/1;display:flex;flex-direction:column;justify-content:space-between;}
        .stat-card:hover{border-color:var(--border-2);}
        .stat-card.clickable{cursor:pointer;}
        .stat-card.clickable:hover{border-color:var(--accent);transform:translateY(-2px);}
        .stat-top{display:flex;justify-content:space-between;align-items:flex-start;}
        .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;}
        .stat-icon i{font-size:19px;}
        .stat-trend{font-size:10px;padding:2px 7px;border-radius:999px;font-weight:500;}
        .stat-num{font-size:32px;font-weight:700;color:var(--text-1);line-height:1;}
        .stat-label{font-size:11px;color:var(--text-4);margin-top:2px;}
        .stat-bar{height:3px;border-radius:999px;background:var(--bg-active);}
        .stat-bar-fill{height:100%;border-radius:999px;}

        /* ── Chart ── */
        .chart-card{background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:24px;}
        .chart-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px;}
        .chart-title{font-size:14px;font-weight:600;color:var(--text-1);}
        .chart-controls{display:flex;gap:8px;align-items:center;}
        .chart-select{background:var(--bg-base);border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:12px;color:var(--text-2);outline:none;cursor:pointer;}

        /* ── Flash ── */
        .flash{padding:12px 16px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px;}
        .flash-success{background:#0a2a16;color:#4ade80;border:1px solid #14532d;}
        .flash-error{background:#2a0a0a;color:#f87171;border:1px solid #7f1d1d;}
        body.lk .flash-success{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;}
        body.lk .flash-error{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}

        /* ── Refresh dot ── */
        .refresh-indicator{position:fixed;bottom:20px;right:20px;background:var(--bg-card);border:1px solid var(--border);border-radius:10px;padding:7px 12px;font-size:11px;color:var(--text-4);display:flex;align-items:center;gap:7px;z-index:100;}
        .refresh-dot{width:7px;height:7px;border-radius:50%;background:#4ade80;animation:blink 2s infinite;}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

        @media(max-width:1100px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
        @media(max-width:768px){.sidebar{transform:translateX(-100%)}.main{margin-left:0}.stats-grid{grid-template-columns:repeat(2,1fr)}}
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
        <a href="{{ route('dashboard') }}" class="sb-item active">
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
            <div class="flash flash-success">
                <i class="ti ti-circle-check" style="font-size:17px"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="flash flash-error">
                <i class="ti ti-alert-circle" style="font-size:17px"></i> {{ session('error') }}
            </div>
        @endif

        <div class="top-bar">
            <div>
                <div class="page-title">SIMPRO – Lab. Desain &amp; Multimedia Unimal</div>
                <div class="page-sub">Selamat datang, <strong>{{ auth()->user()->name }}</strong> — {{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
            <div class="top-right">
                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('order.create') }}" class="btn-add">
                        <i class="ti ti-plus" style="font-size:15px"></i> Tambah Pesanan
                    </a>
                @endif
            </div>
        </div>

        @php
            $totalSelesai = $allOrders->where('status_paling_akhir', 'Selesai')->count();
            $totalPending = $allOrders->whereIn('status_paling_akhir', ['Pending', 'Produksi'])->count();
            $totalBatal   = $allOrders->where('status_paling_akhir', 'Batal')->count();
            $totalKirim   = $allOrders->whereIn('status_paling_akhir', ['Pengiriman', 'Pemasangan', 'Siap Kirim'])->count();
            $totalAll     = $allOrders->count();
            $isAdmin      = auth()->user()->role === 'admin';
        @endphp

        <div class="stats-grid">
            {{-- Selesai --}}
            <div class="stat-card {{ $isAdmin ? 'clickable' : '' }}"
                @if($isAdmin) onclick="window.location='{{ route('order.index') }}?status=Selesai'" @endif>
                <div class="stat-top">
                    <div class="stat-icon" style="background:#0a2a16">
                        <i class="ti ti-circle-check" style="color:#4ade80"></i>
                    </div>
                    <span class="stat-trend" style="background:#0a2a16;color:#4ade80">
                        {{ $totalAll > 0 ? round(($totalSelesai / $totalAll) * 100) : 0 }}%
                    </span>
                </div>
                <div>
                    <div class="stat-num">{{ $totalSelesai }}</div>
                    <div class="stat-label">Pesanan Selesai</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:{{ $totalAll > 0 ? round(($totalSelesai / $totalAll) * 100) : 0 }}%;background:#4ade80"></div>
                </div>
            </div>

            {{-- Pending --}}
            <div class="stat-card {{ $isAdmin ? 'clickable' : '' }}"
                @if($isAdmin) onclick="window.location='{{ route('order.index') }}?status=Pending'" @endif>
                <div class="stat-top">
                    <div class="stat-icon" style="background:#2a1f06">
                        <i class="ti ti-clock-pause" style="color:#fbbf24"></i>
                    </div>
                    <span class="stat-trend" style="background:#2a1f06;color:#fbbf24">Proses</span>
                </div>
                <div>
                    <div class="stat-num">{{ $totalPending }}</div>
                    <div class="stat-label">Pending &amp; Sedang Cetak</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:{{ $totalAll > 0 ? round(($totalPending / $totalAll) * 100) : 0 }}%;background:#fbbf24"></div>
                </div>
            </div>

            {{-- Batal --}}
            <div class="stat-card {{ $isAdmin ? 'clickable' : '' }}"
                @if($isAdmin) onclick="window.location='{{ route('order.index') }}?status=Batal'" @endif>
                <div class="stat-top">
                    <div class="stat-icon" style="background:#2a0a0a">
                        <i class="ti ti-x" style="color:#f87171"></i>
                    </div>
                    <span class="stat-trend" style="background:#2a0a0a;color:#f87171">Dibatalkan</span>
                </div>
                <div>
                    <div class="stat-num">{{ $totalBatal }}</div>
                    <div class="stat-label">Dibatalkan</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:{{ $totalAll > 0 ? round(($totalBatal / $totalAll) * 100) : 0 }}%;background:#f87171"></div>
                </div>
            </div>

            {{-- Pengiriman --}}
            <div class="stat-card {{ $isAdmin ? 'clickable' : '' }}"
                @if($isAdmin) onclick="window.location='{{ route('order.index') }}?status=Pengiriman'" @endif>
                <div class="stat-top">
                    <div class="stat-icon" style="background:#0a1a2a">
                        <i class="ti ti-truck" style="color:#60a5fa"></i>
                    </div>
                    <span class="stat-trend" style="background:#0a1a2a;color:#60a5fa">On the way</span>
                </div>
                <div>
                    <div class="stat-num">{{ $totalKirim }}</div>
                    <div class="stat-label">Pengantaran / Pemasangan</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:{{ $totalAll > 0 ? round(($totalKirim / $totalAll) * 100) : 0 }}%;background:#60a5fa"></div>
                </div>
            </div>
        </div>

        {{-- Grafik Pesanan --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="ti ti-chart-line" style="color:var(--accent);margin-right:6px"></i>
                    Grafik Pesanan Bulanan
                </div>
                <div class="chart-controls">
                    <select id="chartType" class="chart-select" onchange="updateChart()">
                        <option value="bar">Bar Chart</option>
                        <option value="line">Line Chart</option>
                    </select>
                    <select id="chartFilter" class="chart-select" onchange="updateChart()">
                        <option value="all">Semua Pesanan</option>
                        <option value="selesai">Selesai Saja</option>
                    </select>
                </div>
            </div>
            <div style="position:relative;height:260px">
                <canvas id="orderChart"></canvas>
            </div>
        </div>

    </div>
</div>

<div class="refresh-indicator">
    <div class="refresh-dot"></div>
    <span>Live</span>
</div>

@php
    $chartLabels  = json_encode(array_column($grafikData, 'label'));
    $chartTotal   = json_encode(array_column($grafikData, 'total'));
    $chartSelesai = json_encode(array_column($grafikData, 'selesai'));
@endphp

<script>
    // ── Theme ──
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
        rebuildChart();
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

    // ── Chart ──
    var labels   = {!! $chartLabels !!};
    var dataAll  = {!! $chartTotal !!};
    var dataDone = {!! $chartSelesai !!};
    var chartInst = null;

    function isDark() {
        return document.getElementById('body').classList.contains('dk');
    }

    function buildChart() {
        var ctx = document.getElementById('orderChart').getContext('2d');
        var type   = document.getElementById('chartType').value;
        var filter = document.getElementById('chartFilter').value;
        var data   = filter === 'selesai' ? dataDone : dataAll;
        var label  = filter === 'selesai' ? 'Pesanan Selesai' : 'Total Pesanan';
        var color  = filter === 'selesai' ? '#4ade80' : '#6366f1';
        var colorBg = filter === 'selesai' ? 'rgba(74,222,128,.15)' : 'rgba(99,102,241,.15)';
        var gridColor = isDark() ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)';
        var textColor = isDark() ? '#6b7280' : '#94a3b8';

        if (chartInst) { chartInst.destroy(); }

        chartInst = new Chart(ctx, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    backgroundColor: type === 'bar' ? color : colorBg,
                    borderColor: color,
                    borderWidth: 2,
                    borderRadius: type === 'bar' ? 6 : 0,
                    fill: type === 'line',
                    tension: 0.4,
                    pointBackgroundColor: color,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark() ? '#1e2130' : '#fff',
                        titleColor: isDark() ? '#e2e4ef' : '#0f172a',
                        bodyColor: isDark() ? '#9ca3af' : '#475569',
                        borderColor: isDark() ? '#2a2d3a' : '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(ctx) { return ' ' + ctx.parsed.y + ' pesanan'; }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { size: 11 }, stepSize: 1 }
                    }
                }
            }
        });
    }

    function updateChart() { buildChart(); }
    function rebuildChart() { buildChart(); }

    document.addEventListener('DOMContentLoaded', function () { buildChart(); });
</script>
</body>
</html>
