<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// require_once lebih aman — kalau file tidak ada, langsung error jelas
require_once "koneksi.php";

// Pastikan $conn benar-benar ada
if (!$conn) {
    die("<script>alert('Koneksi database gagal, cek file koneksi.php');window.location.href='dashboard.php';</script>");
}

 $pk = "id_barang"; // Sesuaikan dengan primary key tabel barang kamu

// Ambil data transaksi
// SESUDAH (benar)
 $dataTrx = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            --accent-dark: #1a7a30;
            --accent-dim: rgba(52,208,88,0.15);
            --text: #e8f5ec;
            --text-muted: rgba(232,245,236,0.4);
            --text-dim: rgba(232,245,236,0.25);
            --danger: #f87171;
            --danger-dim: rgba(248,113,113,0.12);
            --amber: #fbbf24;
            --amber-dim: rgba(251,191,36,0.15);
            --blue: #60a5fa;
            --blue-dim: rgba(96,165,250,0.15);
            --sidebar-w: 250px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* === SIDEBAR === */
        .sidebar { position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh; background:var(--sidebar-bg); border-right:1px solid var(--sidebar-border); display:flex; flex-direction:column; z-index:100; transition:transform 0.3s ease; }
        .sidebar-brand { padding:24px 22px 20px; border-bottom:1px solid var(--sidebar-border); display:flex; align-items:center; gap:12px; }
        .sidebar-brand .brand-icon { width:38px; height:38px; background:linear-gradient(135deg, var(--accent), #1a7a30); border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 4px 16px -4px rgba(52,208,88,0.3); }
        .sidebar-brand .brand-icon i { color:#fff; width:20px; height:20px; }
        .sidebar-brand span { font-size:17px; font-weight:800; letter-spacing:-0.3px; }
        .sidebar-nav { flex:1; padding:16px 12px; display:flex; flex-direction:column; gap:2px; overflow-y:auto; }
        .nav-label { font-size:10px; font-weight:700; color:var(--text-dim); text-transform:uppercase; letter-spacing:1.5px; padding:16px 12px 8px; }
        .nav-item { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:10px; color:var(--text-muted); text-decoration:none; font-size:13.5px; font-weight:500; transition:all 0.2s ease; position:relative; }
        .nav-item i { width:18px; height:18px; flex-shrink:0; }
        .nav-item:hover { background:var(--sidebar-hover); color:var(--text); }
        .nav-item.active { background:var(--sidebar-active); color:var(--accent); font-weight:600; }
        .nav-item.active::before { content:''; position:absolute; left:-12px; top:50%; transform:translateY(-50%); width:3px; height:24px; background:var(--accent); border-radius:0 3px 3px 0; }
        .nav-item.nav-logout { color:rgba(248,113,113,0.6); padding:11px 14px; margin:0 12px 12px; border-radius:10px; }
        .nav-item.nav-logout:hover { background:rgba(248,113,113,0.08); color:var(--danger); }
        .sidebar-user { padding:16px 18px; border-top:1px solid var(--sidebar-border); display:flex; align-items:center; gap:10px; }
        .sidebar-user .avatar { width:34px; height:34px; border-radius:9px; background:var(--accent-dim); display:flex; align-items:center; justify-content:center; color:var(--accent); font-size:13px; font-weight:800; flex-shrink:0; }
        .sidebar-user .user-info { flex:1; min-width:0; }
        .sidebar-user .user-name { font-size:13px; font-weight:600; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .sidebar-user .user-role { font-size:11px; color:var(--text-dim); font-weight:500; }

        /* === MAIN === */
        .main { margin-left:var(--sidebar-w); min-height:100vh; position:relative; }
        .main::before { content:''; position:fixed; top:-200px; right:-200px; width:600px; height:600px; background:radial-gradient(circle, rgba(52,208,88,0.06) 0%, transparent 70%); pointer-events:none; z-index:0; }
        .topbar { padding:20px 32px; display:flex; align-items:center; justify-content:space-between; position:relative; z-index:1; }
        .topbar-left h1 { font-size:22px; font-weight:800; letter-spacing:-0.5px; }
        .topbar-left p { font-size:13px; color:var(--text-muted); margin-top:2px; }
        .content-area { padding:0 32px 40px; position:relative; z-index:1; }

        .mobile-toggle { display:none; position:fixed; top:16px; left:16px; z-index:200; width:42px; height:42px; border-radius:10px; background:var(--sidebar-bg); border:1px solid var(--sidebar-border); color:var(--text); align-items:center; justify-content:center; cursor:pointer; }
        .mobile-toggle i { width:20px; height:20px; }
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:90; }

        /* === FILTER BAR === */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            animation: fadeUp 0.4s ease forwards;
            opacity: 0;
        }

        .filter-bar input {
            flex: 1;
            max-width: 360px;
            padding: 11px 14px 11px 40px;
            background: var(--card-bg);
            border: 1.5px solid var(--card-border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            outline: none;
            transition: all 0.2s;
            position: relative;
        }

        .filter-bar input::placeholder { color: var(--text-dim); }
        .filter-bar input:focus { border-color: var(--accent); background: rgba(52,208,88,0.04); box-shadow: 0 0 0 4px rgba(52,208,88,0.1); }

        .filter-wrap {
            position: relative;
            flex: 1;
            max-width: 360px;
        }

        .filter-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--text-dim);
            pointer-events: none;
        }

        .filter-count {
            font-size: 12px;
            font-weight: 700;
            color: var(--blue);
            background: var(--blue-dim);
            padding: 6px 14px;
            border-radius: 8px;
            white-space: nowrap;
        }

        /* === TABEL TRANSAKSI === */
        .table-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            overflow: hidden;
            animation: fadeUp 0.4s ease 0.1s forwards;
            opacity: 0;
        }

        .table-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-header .th-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: var(--blue-dim);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
        }

        .table-header .th-icon i { width: 18px; height: 18px; }
        .table-header h2 { font-size: 15px; font-weight: 700; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }

        thead th {
            padding: 12px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(255,255,255,0.02);
            border-bottom: 1px solid var(--card-border);
            white-space: nowrap;
        }

        tbody tr { transition: background 0.15s; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }

        tbody td {
            padding: 14px 20px;
            font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            vertical-align: top;
        }

        .td-id {
            font-weight: 700;
            color: var(--blue);
            font-variant-numeric: tabular-nums;
        }

        .td-date {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
            color: var(--text-muted);
            font-size: 12px;
        }

        .td-cashier {
            font-weight: 600;
        }

        .td-detail-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .td-detail-list li {
            font-size: 12px;
            color: var(--text-muted);
            padding: 2px 0;
            line-height: 1.4;
        }

        .td-detail-list li strong {
            color: var(--text);
            font-weight: 600;
        }

        .td-total {
            font-weight: 800;
            color: var(--accent);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .td-paid {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .td-change {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            color: var(--blue);
            font-weight: 600;
        }

        .td-disc {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            color: var(--danger);
            font-weight: 600;
        }

        .btn-struk {
            background: none;
            border: 1px solid var(--card-border);
            color: var(--text-muted);
            padding: 5px 12px;
            border-radius: 7px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .btn-struk:hover { background: var(--accent-dim); border-color: rgba(52,208,88,0.2); color: var(--accent); }
        .btn-struk i { width: 13px; height: 13px; }

        .table-empty {
            padding: 50px 24px;
            text-align: center;
            color: var(--text-dim);
        }

        .table-empty i { width: 48px; height: 48px; margin-bottom: 12px; opacity: 0.3; }
        .table-empty p { font-size: 14px; font-weight: 500; }
        .table-empty span { font-size: 12px; display: block; margin-top: 4px; }

        .no-result {
            padding: 40px 24px;
            text-align: center;
            color: var(--text-dim);
            display: none;
        }

        .no-result p { font-size: 13px; }

        @keyframes fadeUp { 0%{opacity:0;transform:translateY(16px)} 100%{opacity:1;transform:translateY(0)} }

        /* Responsive */
        @media (max-width: 768px) {
            .mobile-toggle { display: flex; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main { margin-left: 0; }
            .topbar { padding: 20px 20px 20px 68px; }
            .content-area { padding: 0 16px 40px; }
            thead th, tbody td { padding: 10px 12px; }
            .filter-bar { flex-wrap: wrap; }
            .filter-wrap { max-width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) { *,*::before,*::after { animation-duration:0.01ms!important; transition-duration:0.01ms!important; } }
    </style>
</head>
<body>

<?php require_once 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Riwayat Transaksi</h1>
            <p>Semua transaksi yang pernah tercatat</p>
        </div>
    </div>

    <div class="content-area">

        <!-- Filter / Pencarian -->
        <div class="filter-bar">
            <div class="filter-wrap">
                <i data-lucide="search"></i>
                <input type="text" id="searchTrx" placeholder="Cari nama barang, kasir, atau ID transaksi..." autocomplete="off">
            </div>
            <span class="filter-count" id="trxCount"><?= mysqli_num_rows($dataTrx) ?> transaksi</span>
        </div>

        <!-- Tabel -->
        <div class="table-card">
            <div class="table-header">
                <div class="th-icon"><i data-lucide="scroll-text"></i></div>
                <h2>Daftar Transaksi</h2>
            </div>
            <div class="table-wrap">
                <?php if (mysqli_num_rows($dataTrx) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Detail Barang</th>
                            <th>Diskon</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="trxBody">
                        <?php while ($d = mysqli_fetch_assoc($dataTrx)): 
                            // Decode detail JSON
                            $detail = json_decode($d['detail'], true);
                            $detailHtml = '';

                            if (is_array($detail)) {
                                $detailHtml = '<ul class="td-detail-list">';
                                foreach ($detail as $item) {
                                    $nama = htmlspecialchars($item['nama'] ?? '?');
                                    $qty  = (int)($item['qty'] ?? 0);
                                    $harga = (int)($item['harga'] ?? 0);
                                    $detailHtml .= '<li><strong>' . $nama . '</strong> × ' . $qty . ' — <span style="color:var(--accent)">Rp ' . number_format($harga * $qty, 0, ',', '.') . '</span></li>';
                                }
                                $detailHtml .= '</ul>';
                            } else {
                                $detailHtml = '<span style="color:var(--text-dim)">' . htmlspecialchars($d['detail']) . '</span>';
                            }

                            // Format tanggal
                            $tgl = $d['tanggal'];
                            $tglFormatted = date('d M Y, H:i', strtotime($tgl));

                            // Warna kembalian
                            $kelClass = ((int)$d['kembalian'] > 0) ? 'td-change' : '';
                            $kelValue = ((int)$d['kembalian'] > 0) ? 'Rp ' . number_format($d['kembalian'], 0, ',', '.') : '-';

                            // Warna diskon
                            $discValue = ((int)$d['diskon'] > 0) ? '-Rp ' . number_format($d['diskon'], 0, ',', '.') : '-';

                            // Data untuk pencarian JS
                            $searchText = strtolower($d['id'] . ' ' . $d['username'] . ' ' . $d['detail'] . ' ' . $tgl);
                        ?>
                        <tr data-search="<?= htmlspecialchars($searchText) ?>">
                            <td class="td-id">#<?= $d['id'] ?></td>
                            <td class="td-date"><?= $tglFormatted ?></td>
                            <td class="td-cashier"><?= htmlspecialchars($d['username']) ?></td>
                            <td><?= $detailHtml ?></td>
                            <td class="td-disc"><?= $discValue ?></td>
                            <td class="td-total">Rp <?= number_format($d['total'], 0, ',', '.') ?></td>
                            <td class="td-paid">Rp <?= number_format($d['bayar'], 0, ',', '.') ?></td>
                            <td class="<?= $kelClass ?>"><?= $kelValue ?></td>
                            <td>
                                <a href="struk.php?id=<?= $d['id'] ?>" class="btn-struk" target="_blank">
                                    <i data-lucide="printer"></i> Struk
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="no-result" id="noResult">
                    <p>Tidak ada transaksi yang cocok</p>
                </div>

                <?php else: ?>
                    <div class="table-empty">
                        <i data-lucide="receipt"></i>
                        <p>Belum ada riwayat transaksi</p>
                        <span>Transaksi akan muncul di sini setelah diproses</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
    lucide.createIcons();

    // Pencarian / filter
    const searchInput = document.getElementById('searchTrx');
    const rows = document.querySelectorAll('#trxBody tr');
    const noResult = document.getElementById('noResult');
    const countEl = document.getElementById('trxCount');

    searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const text = row.getAttribute('data-search') || '';
            const match = text.includes(keyword);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (rows.length > 0) {
            noResult.style.display = (visible === 0) ? 'block' : 'none';
        }
        countEl.textContent = visible + ' transaksi';
    });

    // Mobile sidebar
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    document.getElementById('mobileToggle').addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    });
</script>

</body>
</html>