<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$id = $_GET['id'] ?? null;
$status = 'hapus_sukses';

if ($id && is_numeric($id)) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // Tabel transaksi punya FK RESTRICT ke pelanggan, jadi kalau
    // pelanggan ini masih punya riwayat transaksi, hapus akan gagal.
    if (mysqli_stmt_errno($stmt) !== 0) {
        $status = 'gagal_hapus';
    }

    mysqli_stmt_close($stmt);
}

header("Location: index.php?status={$status}");
exit;