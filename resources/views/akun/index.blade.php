<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun – SIMPRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .dk{--bg-base:#0f1117;--bg-card:#13151f;--bg-hover:#1a1c29;--bg-active:#1e2130;--border:#2a2d3a;--border-2:#374151;--text-1:#e2e4ef;--text-2:#c4c8dc;--text-3:#9ca3af;--text-4:#6b7280;--text-5:#4b5563;--accent:#6366f1;--accent-h:#4f46e5;}
        body.dk{background:var(--bg-base);color:var(--text-3);}
        body.lk{--bg-base:#f8fafc;--bg-card:#ffffff;--bg-hover:#f1f5f9;--bg-active:#e2e8f0;--border:#e2e8f0;--border-2:#cbd5e1;--text-1:#0f172a;--text-2:#1e293b;--text-3:#475569;--text-4:#64748b;--text-5:#94a3b8;--accent:#6366f1;--accent-h:#4f46e5;}
        body.lk{background:var(--bg-base);color:var(--text-3);}
        *{box-sizing:border-box;margin:0;padding:0;}
        .shell{display:flex;min-height:100vh;}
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
        .main{flex:1;margin-left:240px;padding:28px;min-height:100vh;background:var(--bg-base);}
        .top-bar{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;}
        .page-title{font-size:18px;font-weight:600;color:var(--text-1);}
        .page-sub{font-size:12px;color:var(--text-4);margin-top:3px;}
        .top-right{display:flex;align-items:center;gap:10px;}
        .role-badge{font-size:11px;background:var(--bg-active);color:var(--accent);border:1px solid var(--border);padding:3px 10px;border-radius:999px;}
        .avatar{width:34px;height:34px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#fff;}
        .btn-primary{display:inline-flex;align-items:center;gap:7px;background:var(--accent);color:#fff;border:none;padding:8px 16px;border-radius:9px;font-size:12px;font-weight:500;cursor:pointer;text-decoration:none;transition:background .15s;}
        .btn-primary:hover{background:var(--accent-h);}
        .btn-danger{display:inline-flex;align-items:center;gap:6px;background:transparent;color:#f87171;border:1px solid #7f1d1d;padding:5px 12px;border-radius:8px;font-size:12px;cursor:pointer;transition:all .15s;}
        .btn-danger:hover{background:#2a0a0a;}
        .btn-edit{display:inline-flex;align-items:center;gap:6px;background:transparent;color:var(--accent);border:1px solid var(--border);padding:5px 12px;border-radius:8px;font-size:12px;cursor:pointer;transition:all .15s;text-decoration:none;}
        .btn-edit:hover{border-color:var(--accent);}
        .card{background:var(--bg-card);border:1px solid var(--border);border-radius:14px;overflow:hidden;margin-bottom:24px;}
        .card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
        .card-title{font-size:14px;font-weight:600;color:var(--text-1);}
        .tbl{width:100%;border-collapse:collapse;font-size:13px;}
        .tbl thead tr{background:var(--bg-base);border-bottom:1px solid var(--border);}
        .tbl th{padding:11px 16px;text-align:left;color:var(--text-5);font-size:10px;font-weight:500;text-transform:uppercase;letter-spacing:.07em;}
        .tbl td{padding:12px 16px;color:var(--text-3);border-bottom:1px solid var(--border);}
        .tbl tr:last-child td{border-bottom:none;}
        .tbl tbody tr:hover td{background:var(--bg-hover);}
        .pill{display:inline-flex;padding:2px 9px;border-radius:999px;font-size:11px;font-weight:500;}
        .p-purple{background:#1a0a2a;color:#a78bfa;border:1px solid #4c1d95;}
        .p-blue{background:#0a1a2a;color:#60a5fa;border:1px solid #1e3a5f;}
        body.lk .p-purple{background:#f5f3ff;color:#7c3aed;border:1px solid #ddd6fe;}
        body.lk .p-blue{background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;}
        .flash{padding:12px 16px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px;}
        .flash-success{background:#0a2a16;color:#4ade80;border:1px solid #14532d;}
        .flash-error{background:#2a0a0a;color:#f87171;border:1px solid #7f1d1d;}
        body.lk .flash-success{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;}
        body.lk .flash-error{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}
        /* Modal */
        .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:200;align-items:center;justify-content:center;}
        .modal-overlay.open{display:flex;}
        .modal{background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:28px;width:100%;max-width:440px;position:relative;}
        .modal-title{font-size:15px;font-weight:600;color:var(--text-1);margin-bottom:20px;}
        .form-group{margin-bottom:14px;}
        .form-label{display:block;font-size:11px;color:var(--text-5);text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px;}
        .form-input{width:100%;background:var(--bg-base);border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text-1);outline:none;transition:border-color .15s;}
        .form-input:focus{border-color:var(--accent);}
        .form-select{width:100%;background:var(--bg-base);border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text-1);outline:none;}
        .form-hint{font-size:11px;color:var(--text-5);margin-top:4px;}
        .modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:20px;}
        .btn-cancel{background:transparent;border:1px solid var(--border);color:var(--text-3);padding:8px 16px;border-radius:8px;font-size:12px;cursor:pointer;}
        .btn-cancel:hover{border-color:var(--border-2);}
        @media(max-width:768px){.sidebar{transform:translateX(-100%)}.main{margin-left:0}}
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
        <a href="{{ route('order.create') }}" class="sb-item">
            <i class="ti ti-plus"></i> Tambah Pesanan
        </a>
        <a href="{{ route('order.index') }}" class="sb-item">
            <i class="ti ti-clipboard-list"></i> Semua Pesanan
        </a>
        <a href="{{ route('rekap.index') }}" class="sb-item">
            <i class="ti ti-chart-bar"></i> Rekap Bulanan
        </a>

        <div class="sb-section">Admin</div>
        <a href="{{ route('akun.index') }}" class="sb-item active">
            <i class="ti ti-users"></i> Kelola Akun
        </a>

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
                <div class="page-title">Kelola Akun</div>
                <div class="page-sub">Tambah dan kelola akun pekerja</div>
            </div>
            <div class="top-right">
                <span class="role-badge">Admin</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <button class="btn-primary" onclick="openModal('modal-tambah')">
                    <i class="ti ti-user-plus" style="font-size:15px"></i> Tambah Akun
                </button>
            </div>
        </div>

        {{-- Tabel akun --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="ti ti-users" style="color:var(--accent);margin-right:6px"></i>
                    Daftar Akun ({{ $users->count() }})
                </div>
            </div>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td style="color:var(--text-5)">{{ $loop->iteration }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:30px;height:30px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#fff;flex-shrink:0">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <span style="color:var(--text-1);font-weight:500">{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                        <span style="font-size:10px;color:var(--accent);background:var(--bg-active);padding:1px 6px;border-radius:999px;border:1px solid var(--border)">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td style="color:var(--text-4)">{{ $user->email }}</td>
                            <td>
                                <span class="pill {{ $user->role === 'admin' ? 'p-purple' : 'p-blue' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td style="color:var(--text-5);font-size:12px">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <button class="btn-edit"
                                        onclick="openEdit({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')">
                                        <i class="ti ti-pencil"></i> Edit
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('akun.destroy', $user->id) }}"
                                            onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">
                                                <i class="ti ti-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:var(--text-5)">
                                <i class="ti ti-users-off" style="font-size:28px;display:block;margin-bottom:8px"></i>
                                Belum ada akun
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Akun --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal">
        <div class="modal-title"><i class="ti ti-user-plus" style="color:var(--accent);margin-right:8px"></i>Tambah Akun Baru</div>
        <form method="POST" action="{{ route('akun.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" placeholder="Nama pekerja" required value="{{ old('name') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="email@contoh.com" required value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="produksi" {{ old('role') === 'produksi' ? 'selected' : '' }}>Produksi</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="btn-primary">
                    <i class="ti ti-check"></i> Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Akun --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <div class="modal-title"><i class="ti ti-pencil" style="color:var(--accent);margin-right:8px"></i>Edit Akun</div>
        <form method="POST" id="form-edit">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="edit-name" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="edit-email" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="edit-role" class="form-select" required>
                    <option value="produksi">Produksi</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru <span style="color:var(--text-5)">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-input" placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn-primary">
                    <i class="ti ti-check"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        openModal('modal-tambah');
    });
</script>
@endif

<script>
    function openModal(id) {
        document.getElementById(id).classList.add('open');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }
    // Tutup modal klik di luar
    document.querySelectorAll('.modal-overlay').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (e.target === el) el.classList.remove('open');
        });
    });

    function openEdit(id, name, email, role) {
        document.getElementById('edit-name').value  = name;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-role').value  = role;
        document.getElementById('form-edit').action = '/akun/' + id;
        openModal('modal-edit');
    }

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
