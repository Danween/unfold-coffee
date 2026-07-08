<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$id = $_GET['id'] ?? null;
$status = 'hapus_sukses';

if ($id && is_numeric($id)) {
    try {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } catch (\mysqli_sql_exception $e) {
        // Tabel transaksi punya FK RESTRICT ke pelanggan, jadi kalau
        // pelanggan ini masih punya riwayat transaksi, hapus akan gagal.
        $status = 'gagal_hapus';
    }
}

header("Location: index.php?status={$status}");
exit;