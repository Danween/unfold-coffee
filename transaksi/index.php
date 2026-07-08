<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Transaksi";

$q_transaksi = mysqli_query($koneksi, "
    SELECT t.id_transaksi, t.kode_transaksi, t.tanggal_transaksi, t.total_harga, t.status,
           p.nama_pelanggan
    FROM transaksi t
    JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    ORDER BY t.tanggal_transaksi DESC
");

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <div class="uf-page-eyebrow">Kelola</div>
        <h1 class="uf-page-title">Transaksi</h1>
    </div>
    <a href="tambah.php" class="btn uf-btn-primary">
        <i class="bi bi-plus-lg"></i> Transaksi Baru
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php
        $uf_messages = [
            'tambah_sukses' => ['success', 'Transaksi berhasil disimpan dan stok telah diperbarui.'],
            'hapus_sukses'  => ['success', 'Transaksi berhasil dihapus dan stok telah dikembalikan.'],
            'stok_kurang'   => ['danger', 'Transaksi gagal disimpan. Ada menu yang stoknya tidak mencukupi.'],
        ];
        $msg = $uf_messages[$_GET['status']] ?? null;
    ?>
    <?php if ($msg): ?>
        <script>
            window.ufPendingToast = { type: <?= json_encode($msg[0]) ?>, text: <?= json_encode($msg[1]) ?> };
        </script>
    <?php endif; ?>
<?php endif; ?>

<?php if (mysqli_num_rows($q_transaksi) === 0): ?>
    <div class="uf-panel">
        <div class="uf-empty-state">
            <i class="bi bi-receipt"></i>
            Belum ada transaksi tercatat.
            <div class="mt-3">
                <a href="tambah.php" class="btn uf-btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Transaksi Baru
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="uf-panel p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 uf-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th class="d-none d-md-table-cell">Tanggal</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($t = mysqli_fetch_assoc($q_transaksi)): ?>
                    <tr>
                        <td><span class="uf-cell-title"><?= htmlspecialchars($t['kode_transaksi']) ?></span></td>
                        <td><?= htmlspecialchars($t['nama_pelanggan']) ?></td>
                        <td class="d-none d-md-table-cell"><?= date('d M Y, H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                        <td class="text-end">Rp<?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="detail.php?id=<?= $t['id_transaksi'] ?>" class="uf-icon-btn" aria-label="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="hapus.php?id=<?= $t['id_transaksi'] ?>"
                                   class="uf-icon-btn uf-icon-btn-danger"
                                   aria-label="Hapus"
                                   onclick="return ufConfirmDelete(this, 'Hapus transaksi \'<?= htmlspecialchars(addslashes($t['kode_transaksi'])) ?>\'? Stok menu akan dikembalikan seperti semula.');">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>