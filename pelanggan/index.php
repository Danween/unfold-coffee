<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Pelanggan";

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pelanggan WHERE nama_pelanggan LIKE ? OR no_hp LIKE ? ORDER BY nama_pelanggan ASC");
    $like = "%{$keyword}%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $q_pelanggan = mysqli_stmt_get_result($stmt);
} else {
    $q_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <div class="uf-page-eyebrow">Kelola</div>
        <h1 class="uf-page-title">Pelanggan</h1>
    </div>
    <a href="tambah.php" class="btn uf-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pelanggan
    </a>
</div>

<?php if (isset($_GET['status'])): ?>
    <?php
        $uf_messages = [
            'tambah_sukses' => ['success', 'Pelanggan baru berhasil ditambahkan.'],
            'edit_sukses'   => ['success', 'Data pelanggan berhasil diperbarui.'],
            'hapus_sukses'  => ['success', 'Pelanggan berhasil dihapus.'],
            'gagal_hapus'   => ['danger', 'Pelanggan tidak bisa dihapus karena masih memiliki riwayat transaksi.'],
        ];
        $msg = $uf_messages[$_GET['status']] ?? null;
    ?>
    <?php if ($msg): ?>
        <script>
            window.ufPendingToast = { type: <?= json_encode($msg[0]) ?>, text: <?= json_encode($msg[1]) ?> };
        </script>
    <?php endif; ?>
<?php endif; ?>

<form method="GET" class="uf-search mb-3">
    <i class="bi bi-search"></i>
    <input type="text" name="q" class="uf-input" placeholder="Cari nama atau no. HP..." value="<?= htmlspecialchars($keyword) ?>">
    <?php if ($keyword !== ''): ?>
        <a href="index.php" class="uf-icon-btn" aria-label="Reset pencarian"><i class="bi bi-x-lg"></i></a>
    <?php endif; ?>
</form>

<?php if (mysqli_num_rows($q_pelanggan) === 0): ?>
    <div class="uf-panel">
        <div class="uf-empty-state">
            <i class="bi bi-person-add"></i>
            <?= $keyword !== '' ? 'Pelanggan tidak ditemukan.' : 'Belum ada data pelanggan.' ?>
            <?php if ($keyword === ''): ?>
                <div class="mt-3">
                    <a href="tambah.php" class="btn uf-btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Tambah Pelanggan
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="uf-panel p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 uf-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th class="d-none d-md-table-cell">Email</th>
                        <th class="d-none d-lg-table-cell">Alamat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($q_pelanggan)): ?>
                    <tr>
                        <td>
                            <div class="uf-cell-title"><?= htmlspecialchars($p['nama_pelanggan']) ?></div>
                        </td>
                        <td><?= $p['no_hp'] ? htmlspecialchars($p['no_hp']) : '<span class="uf-muted">—</span>' ?></td>
                        <td class="d-none d-md-table-cell"><?= $p['email'] ? htmlspecialchars($p['email']) : '<span class="uf-muted">—</span>' ?></td>
                        <td class="d-none d-lg-table-cell"><?= $p['alamat'] ? htmlspecialchars($p['alamat']) : '<span class="uf-muted">—</span>' ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="edit.php?id=<?= $p['id_pelanggan'] ?>" class="uf-icon-btn" aria-label="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="hapus.php?id=<?= $p['id_pelanggan'] ?>"
                                   class="uf-icon-btn uf-icon-btn-danger"
                                   aria-label="Hapus"
                                   onclick="return ufConfirmDelete(this, 'Hapus pelanggan \'<?= htmlspecialchars(addslashes($p['nama_pelanggan'])) ?>\'? Data yang dihapus tidak bisa dikembalikan.');">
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