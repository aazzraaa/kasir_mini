<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    die("<script>alert('Hanya admin yang bisa mengakses');window.location.href='dashboard.php';</script>");
}

include "koneksi.php";

 $pk = "id_barang"; // Sesuaikan primary key kamu

 $pesan = '';
 $pesanType = '';

// Proses simpan diskon
if (isset($_POST['simpan_disc'])) {
    $idBarang = (int)$_POST['id_barang'];
    $disc = max(0, min(100, (int)$_POST['disc']));

    $update = mysqli_query($conn, "UPDATE barang SET diskon = $disc WHERE $pk = $idBarang");
    if ($update) {
        $pesan = 'Diskon berhasil diperbarui';
        $pesanType = 'ok';
    } else {
        $pesan = 'Gagal: ' . mysqli_error($conn);
        $pesanType = 'error';
    }
}

// Proses hapus barang
if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM barang WHERE $pk = $idHapus");
    header("Location: barang.php");
    exit;
}

// Ambil semua barang
 $barangList = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

// Ambil data untuk JSON
 $jsonBarang = [];
while ($b = mysqli_fetch_assoc($barangList)) {
    $jsonBarang[] = $b;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Barang & Diskon</title>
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

        /* === LAYOUT 2 KOLOM === */
        .mgr-layout { display:grid; grid-template-columns:1fr 400px; gap:24px; align-items:start; }

        /* === KIRI: DAFTAR BARANG === */
        .list-card { background:var(--card-bg); border:1px solid var(--card-border); border-radius:16px; overflow:hidden; animation:fadeUp 0.4s ease forwards; opacity:0; }
        .list-header { padding:18px 22px; border-bottom:1px solid var(--card-border); display:flex; align-items:center; gap:10px; }
        .list-header .lh-icon { width:38px; height:38px; border-radius:10px; background:var(--accent-dim); display:flex; align-items:center; justify-content:center; color:var(--accent); }
        .list-header .lh-icon i { width:18px; height:18px; }
        .list-header h2 { font-size:15px; font-weight:700; }
        .list-count { margin-left:auto; font-size:11px; font-weight:700; color:var(--blue); background:var(--blue-dim); padding:3px 10px; border-radius:8px; }

        .search-wrap { padding:14px 22px; border-bottom:1px solid var(--card-border); position:relative; }
        .search-wrap input { width:100%; padding:11px 14px 11px 40px; background:rgba(255,255,255,0.05); border:1.5px solid var(--card-border); border-radius:10px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:500; outline:none; transition:all 0.2s; }
        .search-wrap input::placeholder { color:var(--text-dim); }
        .search-wrap input:focus { border-color:var(--accent); background:rgba(52,208,88,0.04); box-shadow:0 0 0 4px rgba(52,208,88,0.1); }
        .search-wrap i { position:absolute; left:38px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:var(--text-dim); pointer-events:none; }

        .mgr-list { max-height:560px; overflow-y:auto; }
        .mgr-list::-webkit-scrollbar { width:6px; }
        .mgr-list::-webkit-scrollbar-track { background:transparent; }
        .mgr-list::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.08); border-radius:3px; }

        .mgr-row { display:flex; align-items:center; gap:14px; padding:14px 22px; border-bottom:1px solid rgba(255,255,255,0.03); cursor:pointer; transition:all 0.15s; }
        .mgr-row:hover { background:rgba(255,255,255,0.03); }
        .mgr-row:last-child { border-bottom:none; }
        .mgr-row.selected { background:var(--sidebar-active); }
        .mgr-row .mr-info { flex:1; min-width:0; }
        .mgr-row .mr-name { font-size:13.5px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .mgr-row .mr-meta { font-size:11px; color:var(--text-dim); margin-top:2px; display:flex; gap:10px; }
        .mgr-row .mr-meta b { color:var(--text-muted); font-weight:600; }
        .mgr-row .mr-price { font-size:14px; font-weight:700; color:var(--accent); white-space:nowrap; }
        .mgr-row .mr-disc-badge { font-size:10px; font-weight:700; color:var(--danger); background:var(--danger-dim); padding:2px 8px; border-radius:6px; white-space:nowrap; }
        .mgr-row .mr-disc-badge.zero { color:var(--text-dim); background:transparent; }
        .mgr-empty { padding:50px 22px; text-align:center; color:var(--text-dim); }
        .mgr-empty i { width:40px; height:40px; margin-bottom:10px; opacity:0.3; }
        .mgr-empty p { font-size:13px; }

        /* === KANAN: DETAIL + ATUR DISKON === */
        .detail-panel { position:sticky; top:20px; animation:fadeUp 0.4s ease 0.1s forwards; opacity:0; }
        .detail-card { background:var(--card-bg); border:1px solid var(--card-border); border-radius:16px; overflow:hidden; }
        .detail-header { padding:22px; border-bottom:1px solid var(--card-border); }
        .detail-header h2 { font-size:15px; font-weight:700; display:flex; align-items:center; gap:8px; }
        .detail-header h2 i { width:18px; height:18px; color:var(--amber); }

        .detail-empty { padding:60px 22px; text-align:center; color:var(--text-dim); }
        .detail-empty i { width:48px; height:48px; margin-bottom:12px; opacity:0.3; }
        .detail-empty p { font-size:14px; font-weight:500; }
        .detail-empty span { font-size:12px; display:block; margin-top:4px; }

        .detail-body { padding:22px; }

        /* Info barang */
        .db-name { font-size:20px; font-weight:800; letter-spacing:-0.3px; margin-bottom:16px; }

        .db-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:24px; }
        .db-info-item { background:rgba(255,255,255,0.03); border:1px solid var(--card-border); border-radius:10px; padding:14px; }
        .db-info-item .dbi-label { font-size:10px; font-weight:700; color:var(--text-dim); text-transform:uppercase; letter-spacing:0.8px; margin-bottom:6px; }
        .db-info-item .dbi-value { font-size:16px; font-weight:800; font-variant-numeric:tabular-nums; }
        .dbi-value.green { color:var(--accent); }
        .dbi-value.blue { color:var(--blue); }
        .dbi-value.amber { color:var(--amber); }

        /* Separator */
        .db-sep { height:1px; background:var(--card-border); margin:0 0 22px; }

        /* Atur diskon */
        .db-section-label { font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
        .db-section-label i { width:16px; height:16px; color:var(--danger); }

        .disc-input-row { display:flex; align-items:center; gap:10px; margin-bottom:14px; }
        .disc-input-row input { flex:1; padding:14px 16px; background:rgba(248,113,113,0.06); border:1.5px solid rgba(248,113,113,0.15); border-radius:10px; color:var(--danger); font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; outline:none; text-align:center; transition:all 0.2s; font-variant-numeric:tabular-nums; }
        .disc-input-row input::placeholder { color:var(--text-dim); font-weight:400; font-size:14px; }
        .disc-input-row input:focus { border-color:var(--danger); background:rgba(248,113,113,0.1); box-shadow:0 0 0 4px rgba(248,113,113,0.15); }
        .disc-input-row .disc-suffix { font-size:16px; font-weight:700; color:var(--text-dim); }

        /* Preview harga */
        .disc-preview { background:rgba(251,191,36,0.06); border:1px solid rgba(251,191,36,0.12); border-radius:12px; padding:16px; margin-bottom:22px; }
        .disc-preview .dp-label { font-size:10px; font-weight:700; color:var(--amber); text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; }
        .dp-row { display:flex; justify-content:space-between; align-items:center; padding:4px 0; font-size:13px; }
        .dp-row .dp-l { color:var(--text-muted); font-weight:500; }
        .dp-row .dp-v { font-weight:600; font-variant-numeric:tabular-nums; }
        .dp-row .dp-v.strike { text-decoration:line-through; color:var(--text-dim); }
        .dp-row .dp-v.disc-color { color:var(--danger); }
        .dp-row.dp-final { border-top:1px solid rgba(251,191,36,0.15); margin-top:8px; padding-top:10px; }
        .dp-row.dp-final .dp-l { font-size:13px; font-weight:700; color:var(--text); }
        .dp-row.dp-final .dp-v { font-size:18px; font-weight:800; color:var(--amber); }

        /* Tombol simpan */
        .btn-simpan { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:14px; background:linear-gradient(135deg, var(--accent), var(--accent-dark)); color:#fff; border:none; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; cursor:pointer; transition:all 0.3s; }
        .btn-simpan:hover { transform:translateY(-2px); box-shadow:0 8px 24px -4px rgba(52,208,88,0.4); }
        .btn-simpan:active { transform:translateY(0); }
        .btn-simpan i { width:18px; height:18px; }

        .btn-hapus-barang { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; padding:10px; background:none; border:1px solid rgba(248,113,113,0.12); color:rgba(248,113,113,0.6); border-radius:8px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:600; cursor:pointer; transition:all 0.2s; margin-top:8px; }
        .btn-hapus-barang:hover { background:var(--danger-dim); color:var(--danger); border-color:rgba(248,113,113,0.25); }
        .btn-hapus-barang i { width:14px; height:14px; }

        /* Pesan */
        .alert-msg { padding:12px 16px; border-radius:10px; font-size:13px; margin-bottom:20px; display:flex; align-items:center; gap:8px; animation:fadeUp 0.3s ease forwards; }
        .alert-msg i { width:16px; height:16px; flex-shrink:0; }
        .alert-msg.ok { background:rgba(52,208,88,0.1); border:1px solid rgba(52,208,88,0.2); color:#86efac; }
        .alert-msg.error { background:var(--danger-dim); border:1px solid rgba(248,113,113,0.2); color:#fca5a5; }

        @keyframes fadeUp { 0%{opacity:0;transform:translateY(16px)} 100%{opacity:1;transform:translateY(0)} }

        @media (max-width:1024px) { .mgr-layout { grid-template-columns:1fr; } .detail-panel { position:static; } }
        @media (max-width:768px) {
            .mobile-toggle { display:flex; }
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar-overlay.open { display:block; }
            .main { margin-left:0; }
            .topbar { padding:20px 20px 20px 68px; }
            .content-area { padding:0 16px 40px; }
            .db-info-grid { grid-template-columns:1fr; }
        }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { animation-duration:0.01ms!important; transition-duration:0.01ms!important; } }
    </style>
</head>
<body>

<?php require_once 'sidebar.php'; ?>

<div id="dataBarang" style="display:none;"
    data-json="<?= htmlspecialchars(json_encode($jsonBarang, JSON_HEX_APOS)) ?>"
    data-pk="<?= htmlspecialchars($pk) ?>">
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Kelola Barang & Diskon</h1>
            <p>Atur harga dan diskon untuk setiap barang</p>
        </div>
    </div>

    <div class="content-area">

        <?php if ($pesan): ?>
            <div class="alert-msg <?= $pesanType ?>">
                <i data-lucide="<?= $pesanType == 'ok' ? 'check-circle' : 'alert-circle' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <div class="mgr-layout">

            <!-- KIRI: Daftar Barang -->
            <div class="list-card">
                <div class="list-header">
                    <div class="lh-icon"><i data-lucide="package"></i></div>
                    <h2>Daftar Barang</h2>
                    <span class="list-count" id="listCount"><?= count($jsonBarang) ?> barang</span>
                </div>
                <div class="search-wrap">
                    <i data-lucide="search"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama barang..." autocomplete="off">
                </div>
                <div class="mgr-list" id="mgrList"></div>
            </div>

            <!-- KANAN: Detail & Atur Diskon -->
            <div class="detail-panel">
                <div class="detail-card">
                    <div class="detail-header">
                        <h2><i data-lucide="tag"></i> Atur Diskon</h2>
                    </div>

                    <div id="detailContent">
                        <div class="detail-empty">
                            <i data-lucide="mouse-pointer-click"></i>
                            <p>Pilih barang di sebelah kiri</p>
                            <span>Klik barang untuk mengatur diskonnya</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
lucide.createIcons();

var dataEl = document.getElementById('dataBarang');
var allBarang = JSON.parse(dataEl.dataset.json);
var pkCol = dataEl.dataset.pk;
var selectedId = null;

function formatRp(n) { return Math.round(n).toLocaleString('id-ID'); }
function escHtml(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

function findBarang(id) {
    for (var i = 0; i < allBarang.length; i++) {
        if (allBarang[i][pkCol] == id) return allBarang[i];
    }
    return null;
}

// ========== DAFTAR KIRI ==========
function renderList(filter) {
    filter = filter || '';
    var container = document.getElementById('mgrList');
    var keyword = filter.toLowerCase();
    var html = '';
    var count = 0;

    for (var i = 0; i < allBarang.length; i++) {
        var b = allBarang[i];
        if (b.nama_barang.toLowerCase().indexOf(keyword) === -1) continue;
        count++;

        var bId = b[pkCol];
        var isSelected = (selectedId == bId);
        var disc = parseInt(b.diskon) || 0;
        var hasDisc = disc > 0;

        html += '<div class="mgr-row' + (isSelected ? ' selected' : '') + '" onclick="selectBarang(' + bId + ')">';
        html += '  <div class="mr-info">';
        html += '      <div class="mr-name">' + escHtml(b.nama_barang) + '</div>';
        html += '      <div class="mr-meta"><span>Stok: <b>' + b.stok + '</b></span><span>Harga: <b>Rp ' + formatRp(b.harga) + '</b></span></div>';
        html += '  </div>';
        html += '  <span class="mr-disc-badge' + (hasDisc ? '' : ' zero') + '">' + (hasDisc ? '-' + disc + '%' : '0%') + '</span>';
        html += '</div>';
    }

    if (count === 0) {
        container.innerHTML = '<div class="mgr-empty"><i data-lucide="package-open"></i><p>Barang tidak ditemukan</p></div>';
    } else {
        container.innerHTML = html;
    }
    document.getElementById('listCount').textContent = count + ' barang';
    lucide.createIcons();
}

// ========== PILIH BARANG ==========
function selectBarang(id) {
    selectedId = id;
    renderList(document.getElementById('searchInput').value);
    renderDetail(id);
}

function renderDetail(id) {
    var b = findBarang(id);
    if (!b) return;

    var harga = parseInt(b.harga) || 0;
    var disc = parseInt(b.diskon) || 0;
    var stok = parseInt(b.stok) || 0;
    var bId = b[pkCol];

    var container = document.getElementById('detailContent');

    var html = '';
    html += '<div class="detail-body">';
    html += '  <div class="db-name">' + escHtml(b.nama_barang) + '</div>';

    // Info grid
    html += '  <div class="db-info-grid">';
    html += '      <div class="db-info-item"><div class="dbi-label">Harga Asli</div><div class="dbi-value green">Rp ' + formatRp(harga) + '</div></div>';
    html += '      <div class="db-info-item"><div class="dbi-label">Stok</div><div class="dbi-value blue">' + stok + '</div></div>';
    html += '      <div class="db-info-item"><div class="dbi-label">Diskon Saat Ini</div><div class="dbi-value amber">' + disc + '%</div></div>';
    html += '      <div class="db-info-item"><div class="dbi-label">Potongan / Item</div><div class="dbi-value" style="color:var(--danger)">- Rp ' + formatRp(Math.round(harga * disc / 100)) + '</div></div>';
    html += '  </div>';

    html += '  <div class="db-sep"></div>';

    // Atur diskon
    html += '  <div class="db-section-label"><i data-lucide="percent"></i> Ubah Diskon</div>';
    html += '  <div class="disc-input-row">';
    html += '      <input type="number" id="discInput" value="' + disc + '" min="0" max="100" placeholder="0" oninput="previewDisc()">';
    html += '      <span class="disc-suffix">%</span>';
    html += '  </div>';

    // Preview
    html += '  <div class="disc-preview" id="discPreview">';
    html += '      <div class="dp-label">Preview Harga</div>';
    html += '  </div>';

    // Form simpan
    html += '  <form method="POST" action="barang.php" id="formDisc">';
    html += '      <input type="hidden" name="simpan_disc" value="1">';
    html += '      <input type="hidden" name="id_barang" value="' + bId + '">';
    html += '      <input type="hidden" name="disc" id="discHidden" value="' + disc + '">';
    html += '      <button type="submit" class="btn-simpan"><i data-lucide="save"></i> Simpan Diskon</button>';
    html += '  </form>';

    html += '  <button type="button" class="btn-hapus-barang" onclick="hapusBarang(' + bId + ',\'' + escHtml(b.nama_barang).replace(/'/g, "\\'") + '\')">';
    html += '      <i data-lucide="trash-2"></i> Hapus Barang Ini';
    html += '  </button>';

    html += '</div>';

    container.innerHTML = html;
    lucide.createIcons();
    previewDisc();
}

// ========== PREVIEW DISKON (realtime) ==========
function previewDisc() {
    var b = findBarang(selectedId);
    if (!b) return;

    var harga = parseInt(b.harga) || 0;
    var disc = Math.max(0, Math.min(100, parseInt(document.getElementById('discInput').value) || 0));
    var discRp = Math.round(harga * disc / 100);
    var hargaFinal = harga - discRp;

    // Update hidden input
    document.getElementById('discHidden').value = disc;

    var preview = document.getElementById('discPreview');
    var hasDisc = disc > 0;

    var html = '<div class="dp-label">Preview Harga</div>';
    html += '<div class="dp-row"><span class="dp-l">Harga asli</span><span class="dp-v' + (hasDisc ? ' strike' : '') + '">Rp ' + formatRp(harga) + '</span></div>';

    if (hasDisc) {
        html += '<div class="dp-row"><span class="dp-l">Diskon ' + disc + '%</span><span class="dp-v disc-color">- Rp ' + formatRp(discRp) + '</span></div>';
    }

    html += '<div class="dp-row dp-final"><span class="dp-l">Harga setelah diskon</span><span class="dp-v">Rp ' + formatRp(hargaFinal) + '</span></div>';

    preview.innerHTML = html;
}

// ========== HAPUS BARANG ==========
function hapusBarang(id, nama) {
    if (!confirm('Hapus barang "' + nama + '"? Tindakan ini tidak bisa dibatalkan.')) return;
    window.location.href = 'barang.php?hapus=' + id;
}

// ========== EVENT ==========
document.getElementById('searchInput').addEventListener('input', function() {
    renderList(this.value);
});

// Mobile sidebar
var sidebar = document.getElementById('sidebar');
var overlay = document.getElementById('sidebarOverlay');
document.getElementById('mobileToggle').addEventListener('click', function() {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
});
overlay.addEventListener('click', function() {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
});

// Init
renderList();
</script>

</body>
</html>