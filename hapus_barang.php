<?php
session_start();

// Cek sudah login
if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit;
}

// Hanya admin yang boleh hapus
if ($_SESSION['role'] != 'admin') {
    die("Hanya admin yang bisa menghapus barang.");
}

include "koneksi.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Cek apakah barang ada
    $cek = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
    if (mysqli_num_rows($cek) == 0) {
        die("Barang tidak ditemukan. <a href='barang.php'>Kembali</a>");
    }

    // Hapus barang
    $hapus = mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

    if ($hapus) {
        echo "<script>
            alert('Barang berhasil dihapus!');
            window.location.href = 'barang.php';
        </script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    header("location: barang.php");
}
?>