<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

 $pk = "id_barang";

 $barangList = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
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

        /* === LAYOUT === */
        .trx-layout { display:grid; grid-template-columns:1fr 420px; gap:24px; align-items:start; }

        /* === KIRI: PILIH BARANG === */
        .search-card { background:var(--card-bg); border:1px solid var(--card-border); border-radius:16px; overflow:hidden; animation:fadeUp 0.4s ease forwards; opacity:0; }
        .search-header { padding:18px 22px; border-bottom:1px solid var(--card-border); display:flex; align-items:center; gap:10px; }
        .search-header .sh-icon { width:38px; height:38px; border-radius:10px; background:var(--accent-dim); display:flex; align-items:center; justify-content:center; color:var(--accent); }
        .search-header .sh-icon i { width:18px; height:18px; }
        .search-header h2 { font-size:15px; font-weight:700; }
        .search-input-wrap { padding:14px 22px; border-bottom:1px solid var(--card-border); position:relative; }
        .search-input-wrap input { width:100%; padding:12px 14px 12px 40px; background:rgba(255,255,255,0.05); border:1.5px solid var(--card-border); border-radius:10px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:500; outline:none; transition:all 0.2s; }
        .search-input-wrap input::placeholder { color:var(--text-dim); }
        .search-input-wrap input:focus { border-color:var(--accent); background:rgba(52,208,88,0.04); box-shadow:0 0 0 4px rgba(52,208,88,0.1); }
        .search-input-wrap i { position:absolute; left:38px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:var(--text-dim); pointer-events:none; }

        .item-list { max-height:520px; overflow-y:auto; }
        .item-list::-webkit-scrollbar { width:6px; }
        .item-list::-webkit-scrollbar-track { background:transparent; }
        .item-list::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.08); border-radius:3px; }

        .item-row { display:flex; align-items:center; gap:14px; padding:14px 22px; border-bottom:1px solid rgba(255,255,255,0.03); transition:background 0.15s; }
        .item-row:hover { background:rgba(255,255,255,0.03); }
        .item-row:last-child { border-bottom:none; }
        .item-row.dimmed { opacity:0.35; }
        .item-row .ir-info { flex:1; min-width:0; cursor:pointer; }
        .item-row .ir-name { font-size:13.5px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .item-row .ir-stok { font-size:11px; color:var(--text-dim); margin-top:2px; }
        .item-row .ir-stok b { color:var(--text-muted); font-weight:600; }
        .item-row .ir-price { font-size:14px; font-weight:700; color:var(--accent); white-space:nowrap; }
        .item-row .ir-add { width:32px; height:32px; border-radius:8px; background:var(--accent-dim); border:none; color:var(--accent); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; flex-shrink:0; }
        .item-row .ir-add:hover { background:var(--accent); color:#fff; transform:scale(1.08); }
        .item-row .ir-add:disabled { opacity:0.3; cursor:not-allowed; transform:none; background:var(--accent-dim); color:var(--accent); }
        .item-row .ir-add i { width:16px; height:16px; }
        .item-empty { padding:40px 22px; text-align:center; color:var(--text-dim); }
        .item-empty i { width:40px; height:40px; margin-bottom:10px; opacity:0.3; }
        .item-empty p { font-size:13px; }

        /* === KANAN: KERANJANG === */
        .cart-panel { position:sticky; top:20px; animation:fadeUp 0.4s ease 0.1s forwards; opacity:0; }
        .cart-card { background:var(--card-bg); border:1px solid var(--card-border); border-radius:16px; overflow:hidden; }
        .cart-header { padding:18px 22px; border-bottom:1px solid var(--card-border); display:flex; align-items:center; justify-content:space-between; }
        .cart-header h2 { font-size:15px; font-weight:700; display:flex; align-items:center; gap:8px; }
        .cart-header h2 i { width:18px; height:18px; color:var(--amber); }
        .cart-badge { font-size:11px; font-weight:700; color:var(--amber); background:var(--amber-dim); padding:2px 10px; border-radius:8px; }
        .cart-items { max-height:340px; overflow-y:auto; }
        .cart-items::-webkit-scrollbar { width:5px; }
        .cart-items::-webkit-scrollbar-track { background:transparent; }
        .cart-items::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.06); border-radius:3px; }

        .cart-item { padding:14px 22px; border-bottom:1px solid rgba(255,255,255,0.03); }
        .cart-item:last-child { border-bottom:none; }
        .ci-top { display:flex; align-items:center; gap:10px; }
        .ci-info { flex:1; min-width:0; }
        .ci-name { font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .ci-sub { font-size:11px; color:var(--text-dim); margin-top:1px; }

        .ci-price-final { font-size:14px; font-weight:800; color:var(--accent); white-space:nowrap; font-variant-numeric:tabular-nums; }
        .ci-price-final.has-disc { color:var(--amber); }

        .ci-remove { width:26px; height:26px; border-radius:6px; background:none; border:none; color:var(--text-dim); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.15s; flex-shrink:0; }
        .ci-remove:hover { background:var(--danger-dim); color:var(--danger); }
        .ci-remove i { width:14px; height:14px; }

        .ci-bottom { display:flex; align-items:center; gap:10px; margin-top:10px; }
        .ci-qty { display:flex; align-items:center; gap:4px; flex-shrink:0; }
        .ci-qty button { width:26px; height:26px; border-radius:6px; background:rgba(255,255,255,0.06); border:1px solid var(--card-border); color:var(--text-muted); display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.15s; font-size:14px; font-weight:700; font-family:'Plus Jakarta Sans',sans-serif; }
        .ci-qty button:hover { background:rgba(255,255,255,0.1); color:var(--text); }
        .ci-qty .qty-num { font-size:13px; font-weight:700; min-width:18px; text-align:center; }

        .ci-disc { display:flex; align-items:center; gap:4px; flex-shrink:0; }
        .ci-disc label { font-size:10px; font-weight:600; color:var(--text-dim); text-transform:uppercase; letter-spacing:0.5px; }
        .ci-disc input { width:50px; padding:5px 6px; background:rgba(248,113,113,0.06); border:1px solid rgba(248,113,113,0.12); border-radius:6px; color:var(--danger); font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; outline:none; text-align:center; transition:all 0.2s; font-variant-numeric:tabular-nums; }
        .ci-disc input::placeholder { color:var(--text-dim); font-weight:400; }
        .ci-disc input:focus { border-color:var(--danger); background:rgba(248,113,113,0.1); box-shadow:0 0 0 3px rgba(248,113,113,0.1); }
        .ci-disc .disc-pct { font-size:11px; color:var(--text-dim); font-weight:600; }

        .ci-price-orig { margin-left:auto; flex-shrink:0; font-size:12px; font-weight:600; color:var(--text-dim); white-space:nowrap; font-variant-numeric:tabular-nums; text-decoration:line-through; opacity:0; transition:opacity 0.2s; }
        .ci-price-orig.visible { opacity:1; }

        .cart-empty { padding:36px 22px; text-align:center; color:var(--text-dim); }
        .cart-empty i { width:40px; height:40px; margin-bottom:10px; opacity:0.3; }
        .cart-empty p { font-size:13px; }

        .cart-summary { padding:18px 22px; border-top:1px solid var(--card-border); }
        .summary-row { display:flex; justify-content:space-between; align-items:center; padding:5px 0; font-size:13px; }
        .summary-row .sr-label { color:var(--text-muted); font-weight:500; }
        .summary-row .sr-value { font-weight:600; font-variant-numeric:tabular-nums; }
        .summary-row.total { border-top:1px solid var(--card-border); margin-top:8px; padding-top:12px; }
        .summary-row.total .sr-label { font-size:14px; font-weight:700; color:var(--text); }
        .summary-row.total .sr-value { font-size:18px; font-weight:800; color:var(--accent); }
        .summary-row.change .sr-value { color:var(--blue); }

        .pay-fields { padding:0 22px 18px; display:flex; flex-direction:column; gap:10px; }
        .pay-field { display:flex; align-items:center; gap:10px; }
        .pay-field label { font-size:12px; font-weight:600; color:var(--text-muted); min-width:60px; }
        .pay-field input { flex:1; padding:10px 12px; background:rgba(255,255,255,0.05); border:1.5px solid var(--card-border); border-radius:8px; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600; outline:none; transition:all 0.2s; font-variant-numeric:tabular-nums; }
        .pay-field input::placeholder { color:var(--text-dim); font-weight:400; }
        .pay-field input:focus { border-color:var(--accent); background:rgba(52,208,88,0.04); box-shadow:0 0 0 3px rgba(52,208,88,0.1); }
        .pay-field .pf-suffix { font-size:12px; font-weight:600; color:var(--text-dim); }

        .btn-proses { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:14px; background:linear-gradient(135deg, var(--accent), var(--accent-dark)); color:#fff; border:none; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; cursor:pointer; transition:all 0.3s; }
        .btn-proses:hover { transform:translateY(-2px); box-shadow:0 8px 24px -4px rgba(52,208,88,0.4); }
        .btn-proses:active { transform:translateY(0); }
        .btn-proses:disabled { opacity:0.4; cursor:not-allowed; transform:none; box-shadow:none; }
        .btn-proses i { width:18px; height:18px; }

        .btn-clear { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; padding:10px; background:none; border:1px solid var(--card-border); color:var(--text-muted); border-radius:8px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:600; cursor:pointer; transition:all 0.2s; margin-top:6px; }
        .btn-clear:hover { background:var(--card-hover); color:var(--text); }
        .btn-clear i { width:14px; height:14px; }

        .hidden-inputs { display:none; }

        @keyframes fadeUp { 0%{opacity:0;transform:translateY(16px)} 100%{opacity:1;transform:translateY(0)} }

        @media (max-width:1100px) { .trx-layout { grid-template-columns:1fr; } .cart-panel { position:static; } }
        @media (max-width:768px) {
            .mobile-toggle { display:flex; }
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar-overlay.open { display:block; }
            .main { margin-left:0; }
            .topbar { padding:20px 20px 20px 68px; }
            .content-area { padding:0 16px 40px; }
        }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { animation-duration:0.01ms!important; transition-duration:0.01ms!important; } }
    </style>
</head>
<body>

<?php require_once 'sidebar.php'; ?>

<div id="dataBarang" style="display:none;"
<?php
 $jsonBarang = [];
while ($b = mysqli_fetch_assoc($barangList)) {
    $jsonBarang[] = $b;
}
echo 'data-json="' . htmlspecialchars(json_encode($jsonBarang, JSON_HEX_APOS)) . '"';
echo 'data-pk="' . htmlspecialchars($pk) . '"';
?>>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Transaksi Baru</h1>
            <p>Klik barang untuk menambahkan, atur diskon per item</p>
        </div>
    </div>

    <div class="content-area">
        <div class="trx-layout">

            <div class="search-card">
                <div class="search-header">
                    <div class="sh-icon"><i data-lucide="search"></i></div>
                    <h2>Pilih Barang</h2>
                </div>
                <div class="search-input-wrap">
                    <i data-lucide="search"></i>
                    <input type="text" id="searchInput" placeholder="Ketik nama barang..." autocomplete="off">
                </div>
                <div class="item-list" id="itemList"></div>
            </div>

            <div class="cart-panel">
                <form method="POST" action="proses_transaksi.php" id="formTrx">
                    <div class="cart-card">
                        <div class="cart-header">
                            <h2><i data-lucide="shopping-bag"></i> Keranjang</h2>
                            <span class="cart-badge" id="cartBadge">0 item</span>
                        </div>
                        <div class="cart-items" id="cartItems">
                            <div class="cart-empty">
                                <i data-lucide="shopping-bag"></i>
                                <p>Klik barang di sebelah kiri untuk menambahkan</p>
                            </div>
                        </div>

                        <div class="cart-summary">
                            <div class="summary-row">
                                <span class="sr-label">Subtotal</span>
                                <span class="sr-value" id="sumSubtotal">Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span class="sr-label">Total Diskon</span>
                                <span class="sr-value" id="sumDiskon" style="color:var(--danger)">- Rp 0</span>
                            </div>
                            <div class="summary-row total">
                                <span class="sr-label">Total Bayar</span>
                                <span class="sr-value" id="sumTotal">Rp 0</span>
                            </div>
                            <div class="summary-row change">
                                <span class="sr-label">Kembalian</span>
                                <span class="sr-value" id="sumKembalian">Rp 0</span>
                            </div>
                        </div>

                        <div class="pay-fields">
                            <div class="pay-field">
                                <label>Bayar</label>
                                <input type="number" id="inputBayar" name="bayar" min="0" placeholder="0">
                                <span class="pf-suffix">Rp</span>
                            </div>
                        </div>

                        <div class="hidden-inputs" id="hiddenInputs"></div>

                        <div style="padding:0 22px 18px;">
                            <button type="submit" class="btn-proses" id="btnProses" disabled>
                                <i data-lucide="credit-card"></i> Proses Pembayaran
                            </button>
                            <button type="button" class="btn-clear" id="btnClear">
                                <i data-lucide="trash-2"></i> Kosongkan Keranjang
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
lucide.createIcons();

var dataEl = document.getElementById('dataBarang');
var allBarang = JSON.parse(dataEl.dataset.json);
var pkCol = dataEl.dataset.pk;

var cart = [];

// ===================== HELPER =====================
function formatRp(n) {
    return Math.round(n).toLocaleString('id-ID');
}

function escHtml(s) {
    var d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

function escAttr(s) {
    return s.replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/'/g,'&#39;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// Cari barang di array allBarang berdasarkan ID (pakai == biar aman)
function findBarang(id) {
    for (var i = 0; i < allBarang.length; i++) {
        if (allBarang[i][pkCol] == id) return allBarang[i];
    }
    return null;
}

// Cari item di keranjang berdasarkan ID
function findCartItem(id) {
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == id) return cart[i];
    }
    return null;
}

// ===================== DAFTAR BARANG KIRI =====================
function renderItemList(filter) {
    filter = filter || '';
    var container = document.getElementById('itemList');
    var keyword = filter.toLowerCase();
    var html = '';

    for (var i = 0; i < allBarang.length; i++) {
        var b = allBarang[i];
        if (b.nama_barang.toLowerCase().indexOf(keyword) === -1) continue;

        var bId = b[pkCol];
        var inCart = findCartItem(bId);
        var sisa = inCart ? (b.stok - inCart.qty) : b.stok;
        var isDim = (sisa <= 0);

        html += '<div class="item-row' + (isDim ? ' dimmed' : '') + '">';
        html += '  <div class="ir-info" onclick="addToCart(' + bId + ')">';
        html += '      <div class="ir-name">' + escHtml(b.nama_barang) + '</div>';
        html += '      <div class="ir-stok">Stok: <b>' + sisa + '</b></div>';
        html += '  </div>';
        html += '  <div class="ir-price">Rp ' + formatRp(b.harga) + '</div>';
        html += '  <button class="ir-add" type="button" onclick="addToCart(' + bId + ')"' + (isDim ? ' disabled' : '') + '>';
        html += '      <i data-lucide="plus"></i>';
        html += '  </button>';
        html += '</div>';
    }

    if (html === '') {
        container.innerHTML = '<div class="item-empty"><i data-lucide="package-open"></i><p>Barang tidak ditemukan</p></div>';
    } else {
        container.innerHTML = html;
    }
    lucide.createIcons();
}

// ===================== KERANJANG =====================
function addToCart(id) {
    var barang = findBarang(id);
    if (!barang) return;

    var existing = findCartItem(id);
    if (existing) {
        if (existing.qty >= barang.stok) return;
        existing.qty++;
    } else {
        cart.push({
            id: barang[pkCol],
            nama: barang.nama_barang,
            harga: barang.harga,
            qty: 1,
            stok: barang.stok,
            disc: 0
        });
    }
    updateAll();
}

function changeQty(id, delta) {
    var item = findCartItem(id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
        cart = cart.filter(function(c) { return c.id != id; });
    } else if (item.qty > item.stok) {
        item.qty = item.stok;
    }
    updateAll();
}

function changeDisc(id, val) {
    var item = findCartItem(id);
    if (!item) return;
    item.disc = Math.max(0, Math.min(100, parseInt(val) || 0));
    updateSummary();
    updateHiddenInputs();
}

function removeFromCart(id) {
    cart = cart.filter(function(c) { return c.id != id; });
    updateAll();
}

document.getElementById('btnClear').addEventListener('click', function() {
    if (cart.length === 0) return;
    if (!confirm('Kosongkan keranjang?')) return;
    cart = [];
    document.getElementById('inputBayar').value = '';
    updateAll();
});

function renderCart() {
    var container = document.getElementById('cartItems');
    var badge = document.getElementById('cartBadge');
    var btn = document.getElementById('btnProses');

    var totalItems = 0;
    for (var i = 0; i < cart.length; i++) totalItems += cart[i].qty;
    badge.textContent = totalItems + ' item';
    btn.disabled = (cart.length === 0);

    if (cart.length === 0) {
        container.innerHTML = '<div class="cart-empty"><i data-lucide="shopping-bag"></i><p>Klik barang di sebelah kiri untuk menambahkan</p></div>';
        lucide.createIcons();
        return;
    }

    var html = '';
    for (var i = 0; i < cart.length; i++) {
        var c = cart[i];
        var hargaAsli = c.harga * c.qty;
        var discRp = Math.round(hargaAsli * c.disc / 100);
        var hargaFinal = hargaAsli - discRp;
        var hasDisc = (c.disc > 0);

        html += '<div class="cart-item">';
        // Baris atas
        html += '  <div class="ci-top">';
        html += '      <div class="ci-info">';
        html += '          <div class="ci-name">' + escHtml(c.nama) + '</div>';
        html += '          <div class="ci-sub">Rp ' + formatRp(c.harga) + ' x ' + c.qty + '</div>';
        html += '      </div>';
        html += '      <div class="ci-price-final' + (hasDisc ? ' has-disc' : '') + '">Rp ' + formatRp(hargaFinal) + '</div>';
        html += '      <button type="button" class="ci-remove" onclick="removeFromCart(' + c.id + ')"><i data-lucide="x"></i></button>';
        html += '  </div>';
        // Baris bawah
        html += '  <div class="ci-bottom">';
        html += '      <div class="ci-qty">';
        html += '          <button type="button" onclick="changeQty(' + c.id + ',-1)">−</button>';
        html += '          <span class="qty-num">' + c.qty + '</span>';
        html += '          <button type="button" onclick="changeQty(' + c.id + ',1)">+</button>';
        html += '      </div>';
        html += '      <div class="ci-disc">';
        html += '          <label>Disc</label>';
        html += '          <input type="number" value="' + c.disc + '" min="0" max="100" placeholder="0" oninput="changeDisc(' + c.id + ',this.value)">';
        html += '          <span class="disc-pct">%</span>';
        html += '      </div>';
        html += '      <span class="ci-price-orig' + (hasDisc ? ' visible' : '') + '">Rp ' + formatRp(hargaAsli) + '</span>';
        html += '  </div>';
        html += '</div>';
    }

    container.innerHTML = html;
    lucide.createIcons();
}

// ===================== RINGKASAN =====================
function updateSummary() {
    var subtotal = 0;
    var totalDiscRp = 0;

    for (var i = 0; i < cart.length; i++) {
        var c = cart[i];
        var hargaAsli = c.harga * c.qty;
        var discRp = Math.round(hargaAsli * c.disc / 100);
        subtotal += hargaAsli;
        totalDiscRp += discRp;
    }

    var totalBayar = subtotal - totalDiscRp;
    var bayar = Math.max(0, parseInt(document.getElementById('inputBayar').value) || 0);
    var kembalian = bayar - totalBayar;

    document.getElementById('sumSubtotal').textContent = 'Rp ' + formatRp(subtotal);
    document.getElementById('sumDiskon').textContent = '- Rp ' + formatRp(totalDiscRp);
    document.getElementById('sumTotal').textContent = 'Rp ' + formatRp(totalBayar);

    var kelEl = document.getElementById('sumKembalian');
    if (bayar > 0 && kembalian >= 0) {
        kelEl.textContent = 'Rp ' + formatRp(kembalian);
        kelEl.style.color = 'var(--blue)';
    } else if (bayar > 0 && kembalian < 0) {
        kelEl.textContent = '- Rp ' + formatRp(Math.abs(kembalian));
        kelEl.style.color = 'var(--danger)';
    } else {
        kelEl.textContent = 'Rp 0';
        kelEl.style.color = 'var(--blue)';
    }
}

// ===================== HIDDEN INPUTS =====================
function updateHiddenInputs() {
    var container = document.getElementById('hiddenInputs');
    var html = '';

    for (var i = 0; i < cart.length; i++) {
        var c = cart[i];
        var hargaAsli = c.harga * c.qty;
        var discRp = Math.round(hargaAsli * c.disc / 100);
        var hargaFinal = hargaAsli - discRp;

        html += '<input type="hidden" name="items[' + i + '][id]" value="' + c.id + '">';
        html += '<input type="hidden" name="items[' + i + '][nama]" value="' + escAttr(c.nama) + '">';
        html += '<input type="hidden" name="items[' + i + '][harga]" value="' + c.harga + '">';
        html += '<input type="hidden" name="items[' + i + '][qty]" value="' + c.qty + '">';
        html += '<input type="hidden" name="items[' + i + '][disc]" value="' + c.disc + '">';
        html += '<input type="hidden" name="items[' + i + '][subtotal]" value="' + hargaFinal + '">';
    }

    container.innerHTML = html;
}

// ===================== UPDATE SEMUA =====================
function updateAll() {
    renderItemList(document.getElementById('searchInput').value);
    renderCart();
    updateSummary();
    updateHiddenInputs();
}

// ===================== EVENT =====================
document.getElementById('searchInput').addEventListener('input', function() {
    renderItemList(this.value);
});

document.getElementById('inputBayar').addEventListener('input', updateSummary);

document.getElementById('formTrx').addEventListener('submit', function(e) {
    if (cart.length === 0) { e.preventDefault(); return; }

    var totalBayar = 0;
    for (var i = 0; i < cart.length; i++) {
        var c = cart[i];
        var hargaAsli = c.harga * c.qty;
        totalBayar += hargaAsli - Math.round(hargaAsli * c.disc / 100);
    }

    var bayar = parseInt(document.getElementById('inputBayar').value) || 0;
    if (bayar < totalBayar) {
        e.preventDefault();
        alert('Uang bayar kurang! Total: Rp ' + totalBayar.toLocaleString('id-ID'));
    }
});

// ===================== INIT =====================
renderItemList();
</script>

</body>
</html>