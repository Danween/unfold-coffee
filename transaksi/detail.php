<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Detail Transaksi";

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT t.*, p.nama_pelanggan, p.no_hp
    FROM transaksi t
    JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    WHERE t.id_transaksi = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$transaksi) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT d.*, m.nama_menu
    FROM detail_transaksi d
    JOIN menu m ON m.id_menu = d.id_menu
    WHERE d.id_transaksi = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$q_detail = mysqli_stmt_get_result($stmt);

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <div class="uf-page-eyebrow">Transaksi</div>
        <h1 class="uf-page-title"><?= htmlspecialchars($transaksi['kode_transaksi']) ?></h1>
    </div>
    <a href="index.php" class="btn uf-btn-ghost btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="uf-panel mb-3">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="uf-label">Pelanggan</div>
            <div class="uf-cell-title"><?= htmlspecialchars($transaksi['nama_pelanggan']) ?></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="uf-label">No. HP</div>
            <div class="uf-cell-title"><?= $transaksi['no_hp'] ? htmlspecialchars($transaksi['no_hp']) : '—' ?></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="uf-label">Tanggal</div>
            <div class="uf-cell-title"><?= date('d M Y, H:i', strtotime($transaksi['tanggal_transaksi'])) ?></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="uf-label">Status</div>
            <span class="uf-badge <?= $transaksi['status'] === 'selesai' ? 'uf-badge-on' : 'uf-badge-off' ?>">
                <?= ucfirst($transaksi['status']) ?>
            </span>
        </div>
    </div>
</div>

<div class="uf-panel p-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0 uf-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = mysqli_fetch_assoc($q_detail)): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_menu']) ?></td>
                    <td class="text-end">Rp<?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
                    <td class="text-end"><?= (int)$d['jumlah'] ?></td>
                    <td class="text-end">Rp<?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end uf-cell-title">Total</td>
                    <td class="text-end uf-cell-title" style="color: var(--uf-orange);">
                        Rp<?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>