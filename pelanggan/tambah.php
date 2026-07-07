<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Tambah Pelanggan";
$errors = [];

$nama_pelanggan = '';
$no_hp = '';
$email = '';
$alamat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama_pelanggan === '') {
        $errors[] = "Nama pelanggan wajib diisi.";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pelanggan (nama_pelanggan, no_hp, email, alamat) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nama_pelanggan, $no_hp, $email, $alamat);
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
    <div class="uf-page-eyebrow">Pelanggan</div>
    <h1 class="uf-page-title">Tambah Pelanggan</h1>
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
            <label class="uf-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="uf-input" value="<?= htmlspecialchars($nama_pelanggan) ?>" placeholder="Contoh: Ahmad Fauzi" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="uf-label">No. HP</label>
                <input type="text" name="no_hp" class="uf-input" value="<?= htmlspecialchars($no_hp) ?>" placeholder="0812xxxxxxx">
            </div>
            <div class="col-6">
                <label class="uf-label">Email</label>
                <input type="email" name="email" class="uf-input" value="<?= htmlspecialchars($email) ?>" placeholder="nama@email.com">
            </div>
        </div>

        <div class="mb-4">
            <label class="uf-label">Alamat</label>
            <textarea name="alamat" class="uf-input" rows="3" placeholder="Alamat lengkap..."><?= htmlspecialchars($alamat) ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn uf-btn-primary">
                <i class="bi bi-check-lg"></i> Simpan Pelanggan
            </button>
            <a href="index.php" class="btn uf-btn-ghost">Batal</a>
        </div>
    </form>
</div>

<?php require '../includes/footer.php'; ?>