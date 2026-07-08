<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Laporan";

$tanggal_dari = trim($_GET['dari'] ?? '');
$tanggal_sampai = trim($_GET['sampai'] ?? '');

// Validasi ringan format tanggal (biar nggak dikirim query aneh-aneh)
$valid_dari = $tanggal_dari !== '' && DateTime::createFromFormat('Y-m-d', $tanggal_dari) !== false;
$valid_sampai = $tanggal_sampai !== '' && DateTime::createFromFormat('Y-m-d', $tanggal_sampai) !== false;

$where = "WHERE t.status = 'selesai'";
$params = [];
$types = "";

if ($valid_dari) {
    $where .= " AND DATE(t.tanggal_transaksi) >= ?";
    $params[] = $tanggal_dari;
    $types .= "s";
}
if ($valid_sampai) {
    $where .= " AND DATE(t.tanggal_transaksi) <= ?";
    $params[] = $tanggal_sampai;
    $types .= "s";
}

$sql = "
    SELECT t.id_transaksi, t.kode_transaksi, t.tanggal_transaksi, t.total_harga, p.nama_pelanggan
    FROM transaksi t
    JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    {$where}
    ORDER BY t.tanggal_transaksi DESC
";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$q_laporan = mysqli_stmt_get_result($stmt);

// Ambil semua baris dulu (buat itung total & render tabel)
$rows = mysqli_fetch_all($q_laporan, MYSQLI_ASSOC);
$total_pendapatan = array_sum(array_column($rows, 'total_harga'));
$total_transaksi = count($rows);

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header">
    <div class="uf-page-eyebrow">Laporan</div>
    <h1 class="uf-page-title">Laporan Penjualan</h1>
</div>

<form method="GET" class="uf-panel mb-3">
    <div class="row g-3 align-items-end">
        <div class="col-6 col-md-3">
            <label class="uf-label">Dari Tanggal</label>
            <input type="date" name="dari" class="uf-input" value="<?= htmlspecialchars($tanggal_dari) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label class="uf-label">Sampai Tanggal</label>
            <input type="date" name="sampai" class="uf-input" value="<?= htmlspecialchars($tanggal_sampai) ?>">
        </div>
        <div class="col-12 col-md-6 d-flex gap-2">
            <button type="submit" class="btn uf-btn-primary">
                <i class="bi bi-funnel"></i> Terapkan Filter
            </button>
            <?php if ($tanggal_dari !== '' || $tanggal_sampai !== ''): ?>
                <a href="index.php" class="btn uf-btn-ghost">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="uf-stat-label">Total Transaksi</div>
                <div class="uf-stat-value"><?= number_format($total_transaksi, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="uf-stat-label">Total Pendapatan</div>
                <div class="uf-stat-value">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($rows)): ?>
    <div class="uf-panel">
        <div class="uf-empty-state">
            <i class="bi bi-inbox"></i>
            Tidak ada transaksi pada rentang tanggal ini.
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
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><span class="uf-cell-title"><?= htmlspecialchars($r['kode_transaksi']) ?></span></td>
                        <td><?= htmlspecialchars($r['nama_pelanggan']) ?></td>
                        <td class="d-none d-md-table-cell"><?= date('d M Y, H:i', strtotime($r['tanggal_transaksi'])) ?></td>
                        <td class="text-end">Rp<?= number_format($r['total_harga'], 0, ',', '.') ?></td>
                        <td class="text-end">
                            <a href="../transaksi/detail.php?id=<?= $r['id_transaksi'] ?>" class="uf-icon-btn" aria-label="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end uf-cell-title d-none d-md-table-cell">Total</td>
                        <td colspan="2" class="text-end d-md-none uf-cell-title">Total</td>
                        <td class="text-end uf-cell-title" style="color: var(--uf-orange);">
                            Rp<?= number_format($total_pendapatan, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>