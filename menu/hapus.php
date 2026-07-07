<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM menu WHERE id_menu = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: index.php?status=hapus_sukses");
exit;