<?php
require 'koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Dashboard";

// Total Menu (yang aktif)
$q_menu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM menu WHERE status = 'aktif'");
$total_menu = mysqli_fetch_assoc($q_menu)['total'];

// Total Pelanggan
$q_pelanggan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan");
$total_pelanggan = mysqli_fetch_assoc($q_pelanggan)['total'];

// Total Transaksi (yang selesai)
$q_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE status = 'selesai'");
$total_transaksi = mysqli_fetch_assoc($q_transaksi)['total'];

// Total Pendapatan (dari transaksi yang selesai)
$q_pendapatan = mysqli_query($koneksi, "SELECT COALESCE(SUM(total_harga), 0) AS total FROM transaksi WHERE status = 'selesai'");
$total_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'];

// 5 transaksi terbaru (buat panel bawah)
$q_recent = mysqli_query($koneksi, "
    SELECT t.kode_transaksi, p.nama_pelanggan, t.total_harga, t.tanggal_transaksi
    FROM transaksi t
    JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    ORDER BY t.tanggal_transaksi DESC
    LIMIT 5
");

require 'includes/header.php';
require 'includes/sidebar.php';
?>

<div class="uf-page-header">
    <div class="uf-page-eyebrow">Overview</div>
    <h1 class="uf-page-title">Dashboard</h1>
</div>

<div class="row g-3 g-lg-4">
    <div class="col-6 col-lg-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-cup-hot"></i></div>
            <div>
                <div class="uf-stat-label">Total Menu</div>
                <div class="uf-stat-value"><?= number_format($total_menu, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-people"></i></div>
            <div>
                <div class="uf-stat-label">Total Pelanggan</div>
                <div class="uf-stat-value"><?= number_format($total_pelanggan, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="uf-stat-label">Total Transaksi</div>
                <div class="uf-stat-value"><?= number_format($total_transaksi, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="uf-stat-card">
            <div class="uf-stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="uf-stat-label">Total Pendapatan</div>
                <div class="uf-stat-value">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="uf-panel mt-4">
    <div class="uf-panel-title">Transaksi Terbaru</div>

    <?php if (mysqli_num_rows($q_recent) === 0): ?>
        <div class="uf-empty-state">
            <i class="bi bi-inbox"></i>
            Belum ada transaksi yang tercatat.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($q_recent)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['kode_transaksi']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= date('d M Y, H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                        <td class="text-end">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>