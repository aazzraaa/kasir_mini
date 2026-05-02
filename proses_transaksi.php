<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

 $items   = $_POST['items'] ?? [];
 $bayar   = (int)($_POST['bayar'] ?? 0);
 $username = $_SESSION['username'];
 $pk = "id_barang"; // Sesuaikan

if (empty($items)) {
    die("<script>alert('Keranjang kosong');window.location.href='transaksi.php';</script>");
}

 $subtotal = 0;
 $totalDiscRp = 0;

foreach ($items as $item) {
    $hargaAsli = (int)$item['harga'] * (int)$item['qty'];
    $discPct   = max(0, min(100, (int)($item['disc'] ?? 0)));
    $discRp    = (int)round($hargaAsli * $discPct / 100);
    $subtotal += $hargaAsli;
    $totalDiscRp += $discRp;
}

 $total      = $subtotal - $totalDiscRp;
 $kembalian  = $bayar - $total;

if ($bayar < $total) {
    die("<script>alert('Uang bayar kurang! Total: Rp " . number_format($total, 0, ',', '.') . "');window.history.back();</script>");
}

// Kurangi stok
foreach ($items as $item) {
    $id  = (int)$item['id'];
    $qty = (int)$item['qty'];
    if ($qty <= 0) continue;
    mysqli_query($conn, "UPDATE barang SET stok = stok - $qty WHERE $pk = $id AND stok >= $qty");
}

// Simpan transaksi
 $detailJson = json_encode($items, JSON_UNESCAPED_UNICODE);
 $tanggal = date('Y-m-d H:i:s');

 $simpan = mysqli_query($conn, "
    INSERT INTO transaksi (username, detail, subtotal, diskon, total, bayar, kembalian, tanggal)
    VALUES ('$username', '$detailJson', '$subtotal', '$totalDiscRp', '$total', '$bayar', '$kembalian', '$tanggal')
");

if ($simpan) {
    $trxId = mysqli_insert_id($conn);
    header("Location: struk.php?id=$trxId");
    exit;
} else {
    die("<script>alert('Gagal menyimpan: " . addslashes(mysqli_error($conn)) . "');window.history.back();</script>");
}