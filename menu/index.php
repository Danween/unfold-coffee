<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Menu Kopi";

$q_menu = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id_menu DESC");

// Icon per kategori
function uf_kategori_icon($kategori) {
    switch ($kategori) {
        case 'Coffee': return 'bi-cup-hot';
        case 'Non-Coffee': return 'bi-cup-straw';
        case 'Snack': return 'bi-basket';
        default: return 'bi-egg-fried';
    }
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <div class="uf-page-eyebrow">Kelola</div>
        <h1 class="uf-page-title">Menu Kopi</h1>
    </div>
    <a href="tambah.php" class="btn uf-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Menu
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php
        $uf_messages = [
            'tambah_sukses' => ['success', 'Menu baru berhasil ditambahkan.'],
            'edit_sukses'   => ['success', 'Menu berhasil diperbarui.'],
            'hapus_sukses'  => ['success', 'Menu berhasil dihapus.'],
            'gagal_hapus'   => ['danger', 'Menu tidak bisa dihapus karena sudah pernah dipakai di transaksi. Nonaktifkan saja menunya kalau tidak mau dijual lagi.'],
        ];
        $msg = $uf_messages[$_GET['status']] ?? null;
    ?>
    <?php if ($msg): ?>
        <script>
            window.ufPendingToast = { type: <?= json_encode($msg[0]) ?>, text: <?= json_encode($msg[1]) ?> };
        </script>
    <?php endif; ?>
<?php endif; ?>

<?php if (mysqli_num_rows($q_menu) === 0): ?>
    <div class="uf-panel">
        <div class="uf-empty-state">
            <i class="bi bi-cup"></i>
            Belum ada menu kopi. Yuk tambahkan menu pertama.
            <div class="mt-3">
                <a href="tambah.php" class="btn uf-btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Menu
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php while ($m = mysqli_fetch_assoc($q_menu)): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="uf-menu-card">
                <div class="uf-menu-card-top">
                    <div class="uf-menu-icon"><i class="bi <?= uf_kategori_icon($m['kategori']) ?>"></i></div>
                    <span class="uf-badge <?= $m['status'] === 'aktif' ? 'uf-badge-on' : 'uf-badge-off' ?>">
                        <?= $m['status'] === 'aktif' ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </div>

                <div class="uf-menu-name"><?= htmlspecialchars($m['nama_menu']) ?></div>
                <div class="uf-menu-kategori"><?= htmlspecialchars($m['kategori']) ?></div>

                <div class="uf-menu-price">Rp<?= number_format($m['harga'], 0, ',', '.') ?></div>

                <div class="uf-menu-stok <?= $m['stok'] <= 5 ? 'uf-menu-stok-low' : '' ?>">
                    <i class="bi bi-box-seam"></i> Stok: <?= (int)$m['stok'] ?>
                </div>

                <div class="uf-menu-actions">
                    <a href="edit.php?id=<?= $m['id_menu'] ?>" class="uf-icon-btn" aria-label="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="hapus.php?id=<?= $m['id_menu'] ?>"
                       class="uf-icon-btn uf-icon-btn-danger"
                       aria-label="Hapus"
                       onclick="return ufConfirmDelete(this, 'Hapus menu \'<?= htmlspecialchars(addslashes($m['nama_menu'])) ?>\'? Data yang dihapus tidak bisa dikembalikan.');">
                        <i class="bi bi-trash3"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>