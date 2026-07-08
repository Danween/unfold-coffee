<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    mysqli_begin_transaction($koneksi);
    try {
        // 1. Ambil semua item di transaksi ini, buat dikembalikan stoknya
        $stmt = mysqli_prepare($koneksi, "SELECT id_menu, jumlah FROM detail_transaksi WHERE id_transaksi = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $items = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        // 2. Kembalikan stok tiap menu
        foreach ($items as $item) {
            $stmt = mysqli_prepare($koneksi, "UPDATE menu SET stok = stok + ? WHERE id_menu = ?");
            mysqli_stmt_bind_param($stmt, "ii", $item['jumlah'], $item['id_menu']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // 3. Hapus transaksi (detail_transaksi otomatis ikut terhapus, ON DELETE CASCADE)
        $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id_transaksi = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        mysqli_commit($koneksi);
        header("Location: index.php?status=hapus_sukses");
        exit;

    } catch (\Throwable $e) {
        mysqli_rollback($koneksi);
    }
}

header("Location: index.php");
exit;