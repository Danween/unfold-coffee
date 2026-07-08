<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$id = $_GET['id'] ?? null;
$status = 'hapus_sukses';

if ($id && is_numeric($id)) {
    try {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM menu WHERE id_menu = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } catch (\mysqli_sql_exception $e) {
        // Menu ini masih dipakai di detail_transaksi (FK RESTRICT), jangan sampai crash
        $status = 'gagal_hapus';
    }
}

header("Location: index.php?status={$status}");
exit;