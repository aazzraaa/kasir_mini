<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --sidebar-bg: #071a0a;
            --sidebar-hover: rgba(52,208,88,0.08);
            --sidebar-active: rgba(52,208,88,0.14);
            --sidebar-border: rgba(255,255,255,0.06);
            --page-bg: #0c1f10;
            --card-bg: rgba(255,255,255,0.04);
            --card-border: rgba(255,255,255,0.07);
            --card-hover: rgba(255,255,255,0.07);
            --accent: #34d058;
            --accent-dim: rgba(52,208,88,0.15);
            --text: #e8f5ec;
            --text-muted: rgba(232,245,236,0.4);
            --text-dim: rgba(232,245,236,0.25);
            --danger: #f87171;
            --blue: #60a5fa;
            --amber: #fbbf24;
            --sidebar-w: 250px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 22px 20px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), #1a7a30);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 16px -4px rgba(52,208,88,0.3);
        }

        .sidebar-brand .brand-icon i { color: #fff; width: 20px; height: 20px; }

        .sidebar-brand span {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--text);
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 16px 12px 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-item i { width: 18px; height: 18px; flex-shrink: 0; }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: var(--text);
        }

        .nav-item.active {
            background: var(--sidebar-active);
            color: var(--accent);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 24px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        .nav-item.nav-logout {
            color: rgba(248,113,113,0.6);
            padding: 11px 14px;
            margin: 0 12px 12px;
            border-radius: 10px;
        }
        .nav-item.nav-logout:hover {
            background: rgba(248,113,113,0.08);
            color: var(--danger);
        }

        .sidebar-user {
            padding: 16px 18px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-user .avatar {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--accent-dim);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 13px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .sidebar-user .user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user .user-role {
            font-size: 11px;
            color: var(--text-dim);
            font-weight: 500;
        }

        /* ============ MAIN CONTENT ============ */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            position: relative;
        }

        .main::before {
            content: '';
            position: fixed;
            top: -200px; right: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(52,208,88,0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* Topbar */
        .topbar {
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }

        .topbar-left h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .topbar-left p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-btn {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
        }

        .topbar-btn:hover {
            background: var(--card-hover);
            color: var(--text);
        }

        .topbar-btn i { width: 18px; height: 18px; }

        /* Content area */
        .content-area {
            padding: 0 32px 40px;
            position: relative;
            z-index: 1;
        }

        /* Welcome banner */
        .welcome-banner {
            background: linear-gradient(135deg, rgba(52,208,88,0.12) 0%, rgba(26,122,48,0.08) 100%);
            border: 1px solid rgba(52,208,88,0.15);
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            animation: fadeUp 0.5s ease forwards;
            opacity: 0;
        }

        .welcome-banner .wb-text h2 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .welcome-banner .wb-text p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .welcome-banner .wb-text p strong {
            color: var(--accent);
            font-weight: 600;
        }

        .welcome-banner .wb-time {
            text-align: right;
            flex-shrink: 0;
        }

        .welcome-banner .wb-time .time-clock {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            font-variant-numeric: tabular-nums;
        }

        .welcome-banner .wb-time .time-date {
            font-size: 12px;
            color: var(--text-dim);
            margin-top: 2px;
        }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 14px;
            padding: 22px;
            transition: all 0.3s ease;
            animation: fadeUp 0.5s ease forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            border-radius: 50%;
            filter: blur(50px);
            opacity: 0.15;
            pointer-events: none;
        }

        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(1)::after { background: var(--accent); }
        .stat-card:nth-child(2) { animation-delay: 0.1s; }
        .stat-card:nth-child(2)::after { background: var(--blue); }
        .stat-card:nth-child(3) { animation-delay: 0.15s; }
        .stat-card:nth-child(3)::after { background: var(--amber); }

        .stat-card:hover {
            background: var(--card-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 32px -8px rgba(0,0,0,0.3);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-header .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .stat-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i { width: 18px; height: 18px; }

        .stat-icon.green  { background: var(--accent-dim); color: var(--accent); }
        .stat-icon.blue   { background: rgba(96,165,250,0.15); color: var(--blue); }
        .stat-icon.amber  { background: rgba(251,191,36,0.15); color: var(--amber); }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 6px;
        }

        .stat-sub {
            font-size: 12px;
            color: var(--text-dim);
            font-weight: 500;
        }

        /* Action cards */
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .action-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 14px;
            padding: 28px 22px;
            text-align: center;
            text-decoration: none;
            color: var(--text);
            transition: all 0.3s ease;
            cursor: pointer;
            animation: fadeUp 0.5s ease forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .action-card:nth-child(1) { animation-delay: 0.2s; }
        .action-card:nth-child(2) { animation-delay: 0.25s; }
        .action-card:nth-child(3) { animation-delay: 0.3s; }

        .action-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.02));
            pointer-events: none;
        }

        .action-card:hover {
            background: var(--card-hover);
            transform: translateY(-4px);
            box-shadow: 0 16px 40px -10px rgba(0,0,0,0.35);
            border-color: rgba(255,255,255,0.12);
        }

        .action-card .ac-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            transition: transform 0.3s ease;
        }

        .action-card:hover .ac-icon { transform: scale(1.08); }

        .action-card .ac-icon i { width: 24px; height: 24px; }

        .ac-icon.green  { background: var(--accent-dim); color: var(--accent); }
        .ac-icon.blue   { background: rgba(96,165,250,0.15); color: var(--blue); }
        .ac-icon.red    { background: rgba(248,113,113,0.12); color: var(--danger); }

        .action-card h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .action-card p {
            font-size: 12px;
            color: var(--text-dim);
            line-height: 1.5;
        }

        .action-card .ac-arrow {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 14px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .action-card .ac-arrow i { width: 14px; height: 14px; transition: transform 0.2s; }

        .action-card:hover .ac-arrow { color: var(--accent); }
        .action-card:hover .ac-arrow i { transform: translateX(3px); }

        .action-card.ac-red:hover .ac-arrow { color: var(--danger); }

        /* Animations */
        @keyframes fadeUp {
            0%   { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Mobile sidebar toggle */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 16px; left: 16px;
            z-index: 200;
            width: 42px; height: 42px;
            border-radius: 10px;
            background: var(--sidebar-bg);
            border: 1px solid var(--sidebar-border);
            color: var(--text);
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .mobile-toggle i { width: 20px; height: 20px; }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 90;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-grid, .actions-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .mobile-toggle { display: flex; }

            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }

            .main { margin-left: 0; }

            .topbar { padding: 20px 20px 20px 68px; }
            .content-area { padding: 0 20px 40px; }

            .stats-grid, .actions-grid { grid-template-columns: 1fr; }

            .welcome-banner {
                flex-direction: column;
                text-align: center;
            }
            .welcome-banner .wb-time { text-align: center; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

<!-- ===== SIDEBAR (file terpisah) ===== -->
<?php require_once 'sidebar.php'; ?>

<!-- MAIN -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Dashboard</h1>
            <p>Ringkasan aktivitas kasir hari ini</p>
        </div>
        <div class="topbar-right">
            <button class="topbar-btn" title="Notifikasi">
                <i data-lucide="bell"></i>
            </button>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="wb-text">
                <h2>Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></h2>
                <p>Semangat melayani pelanggan hari ini!</p>
            </div>
            <div class="wb-time">
                <div class="time-clock" id="liveClock">--:--:--</div>
                <div class="time-date" id="liveDate">-</div>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Transaksi Hari Ini</span>
                    <div class="stat-icon green"><i data-lucide="receipt"></i></div>
                </div>
                <div class="stat-value" id="statTransaksi">0</div>
                <div class="stat-sub">Total transaksi</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Pendapatan Hari Ini</span>
                    <div class="stat-icon blue"><i data-lucide="banknote"></i></div>
                </div>
                <div class="stat-value" id="statPendapatan">Rp 0</div>
                <div class="stat-sub">Omzet kasir</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Item Terjual</span>
                    <div class="stat-icon amber"><i data-lucide="package"></i></div>
                </div>
                <div class="stat-value" id="statItem">0</div>
                <div class="stat-sub">Jumlah item</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="section-title">Menu Cepat</div>
        <div class="actions-grid">

            <a href="transaksi.php" class="action-card">
                <div class="ac-icon green"><i data-lucide="plus-circle"></i></div>
                <h3>Transaksi Baru</h3>
                <p>Buat transaksi penjualan baru untuk pelanggan</p>
                <span class="ac-arrow">Mulai <i data-lucide="arrow-right"></i></span>
            </a>

            <a href="tampil_transaksi.php" class="action-card">
                <div class="ac-icon blue"><i data-lucide="file-search"></i></div>
                <h3>Riwayat Transaksi</h3>
                <p>Lihat dan cari data transaksi yang sudah tercatat</p>
                <span class="ac-arrow">Lihat <i data-lucide="arrow-right"></i></span>
            </a>

            <a href="logout.php" class="action-card ac-red" onclick="return confirm('Yakin ingin logout?')">
                <div class="ac-icon red"><i data-lucide="log-out"></i></div>
                <h3>Logout</h3>
                <p>Akhiri sesi dan keluar dari sistem kasir</p>
                <span class="ac-arrow">Keluar <i data-lucide="arrow-right"></i></span>
            </a>

        </div>

    </div>
</div>

<script>
    // Inisialisasi ikon
    lucide.createIcons();

    // === JAM LIVE ===
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('liveClock').textContent = h + ':' + m + ':' + s;

        const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        document.getElementById('liveDate').textContent =
            hari[now.getDay()] + ', ' + now.getDate() + ' ' + bulan[now.getMonth()] + ' ' + now.getFullYear();
    }
    updateClock();
    setInterval(updateClock, 1000);

    // === MOBILE SIDEBAR ===
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('mobileToggle');

    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    });

    // === ANGKA ANIMASI (demo) ===
    function animateValue(el, end, prefix, duration) {
        let start = 0;
        const step = end / (duration / 16);
        const timer = setInterval(() => {
            start += step;
            if (start >= end) {
                start = end;
                clearInterval(timer);
            }
            if (prefix === 'Rp ') {
                el.textContent = 'Rp ' + Math.floor(start).toLocaleString('id-ID');
            } else {
                el.textContent = Math.floor(start).toLocaleString('id-ID');
            }
        }, 16);
    }

    setTimeout(() => {
        animateValue(document.getElementById('statTransaksi'),  24,      '',     800);
        animateValue(document.getElementById('statPendapatan'), 1850000, 'Rp ', 1000);
        animateValue(document.getElementById('statItem'),       67,      '',     900);
    }, 400);
</script>

</body>
</html>