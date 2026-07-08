<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Tambah Menu";
$errors = [];

$nama_menu = '';
$kategori  = 'Coffee';
$deskripsi = '';
$harga     = '';
$stok      = '';
$status    = 'aktif';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = trim($_POST['nama_menu'] ?? '');
    $kategori  = $_POST['kategori'] ?? 'Coffee';
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga     = $_POST['harga'] ?? '';
    $stok      = $_POST['stok'] ?? '';
    $status    = $_POST['status'] ?? 'aktif';

    if ($nama_menu === '') {
        $errors[] = "Nama menu wajib diisi.";
    }
    if ($harga === '' || !is_numeric($harga) || $harga < 0) {
        $errors[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }
    if ($stok === '' || !is_numeric($stok) || $stok < 0) {
        $errors[] = "Stok harus berupa angka dan tidak boleh negatif.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO menu (nama_menu, kategori, deskripsi, harga, stok, status) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssdis", $nama_menu, $kategori, $deskripsi, $harga, $stok, $status);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php?status=tambah_sukses");
        exit;
    }
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header">
    <div class="uf-page-eyebrow">Menu Kopi</div>
    <h1 class="uf-page-title">Tambah Menu</h1>
</div>

<?php if (!empty($errors)): ?>
    <div class="uf-alert uf-alert-danger mb-3">
        <i class="bi bi-exclamation-circle"></i>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="uf-panel" style="max-width: 560px;">
    <form method="POST" novalidate>
        <div class="mb-3">
            <label class="uf-label">Nama Menu</label>
            <input type="text" name="nama_menu" class="uf-input" value="<?= htmlspecialchars($nama_menu) ?>" placeholder="Contoh: Cappuccino" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="uf-label">Kategori</label>
                <select name="kategori" class="uf-input">
                    <?php foreach (['Coffee', 'Non-Coffee', 'Snack', 'Lainnya'] as $k): ?>
                        <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6">
                <label class="uf-label">Status</label>
                <select name="status" class="uf-input">
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="uf-label">Harga (Rp)</label>
                <input type="number" name="harga" class="uf-input" value="<?= htmlspecialchars($harga) ?>" min="0" step="500" placeholder="20000" required>
            </div>
            <div class="col-6">
                <label class="uf-label">Stok</label>
                <input type="number" name="stok" class="uf-input" value="<?= htmlspecialchars($stok) ?>" min="0" placeholder="50" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="uf-label">Deskripsi</label>
            <textarea name="deskripsi" class="uf-input" rows="3" placeholder="Deskripsi singkat menu..."><?= htmlspecialchars($deskripsi) ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn uf-btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Menu
            </button>
            <a href="index.php" class="btn uf-btn-ghost">Batal</a>
        </div>
    </form>
</div>

<?php require '../includes/footer.php'; ?>