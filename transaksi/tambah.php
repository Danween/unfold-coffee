<?php
require '../koneksi.php';
/** @var mysqli $koneksi */

$page_title = "Transaksi Baru";
$errors = [];

$id_pelanggan_selected = $_POST['id_pelanggan'] ?? '';
$menu_ids   = $_POST['id_menu'] ?? [];
$jumlahs    = $_POST['jumlah'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Validasi dasar ---
    if ($id_pelanggan_selected === '' || !is_numeric($id_pelanggan_selected)) {
        $errors[] = "Pelanggan wajib dipilih.";
    }

    // Bersihkan baris item yang kosong (menu belum dipilih)
    $items = [];
    foreach ($menu_ids as $i => $mid) {
        $qty = (int)($jumlahs[$i] ?? 0);
        if ($mid !== '' && $qty > 0) {
            // Gabungkan kalau menu yang sama dipilih di beberapa baris
            if (isset($items[$mid])) {
                $items[$mid] += $qty;
            } else {
                $items[$mid] = $qty;
            }
        }
    }

    if (empty($items)) {
        $errors[] = "Minimal harus ada 1 menu yang dipilih dengan jumlah lebih dari 0.";
    }

    // --- Validasi stok & ambil harga terkini dari database (jangan percaya input client) ---
    $item_detail = []; // id_menu => ['nama' => ..., 'harga' => ..., 'stok' => ..., 'qty' => ...]
    if (empty($errors)) {
        foreach ($items as $id_menu => $qty) {
            $stmt = mysqli_prepare($koneksi, "SELECT nama_menu, harga, stok FROM menu WHERE id_menu = ? AND status = 'aktif'");
            mysqli_stmt_bind_param($stmt, "i", $id_menu);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $m = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);

            if (!$m) {
                $errors[] = "Salah satu menu yang dipilih tidak ditemukan/tidak aktif.";
                continue;
            }
            if ($qty > $m['stok']) {
                $errors[] = "Stok \"{$m['nama_menu']}\" tidak mencukupi (tersisa {$m['stok']}, diminta {$qty}).";
                continue;
            }

            $item_detail[$id_menu] = [
                'nama'  => $m['nama_menu'],
                'harga' => $m['harga'],
                'qty'   => $qty,
                'subtotal' => $m['harga'] * $qty,
            ];
        }
    }

    // --- Simpan transaksi (pakai transaction MySQL biar atomic) ---
    if (empty($errors)) {
        $total_harga = array_sum(array_column($item_detail, 'subtotal'));

        mysqli_begin_transaction($koneksi);
        try {
            // 1. Insert header transaksi dulu (kode sementara)
            $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi (kode_transaksi, id_pelanggan, total_harga, status) VALUES (?, ?, ?, 'selesai')");
            $kode_sementara = 'TEMP-' . uniqid();
            mysqli_stmt_bind_param($stmt, "sid", $kode_sementara, $id_pelanggan_selected, $total_harga);
            mysqli_stmt_execute($stmt);
            $id_transaksi = mysqli_insert_id($koneksi);
            mysqli_stmt_close($stmt);

            // 2. Update jadi kode transaksi resmi berdasarkan ID
            $kode_transaksi = 'TRX-' . str_pad($id_transaksi, 4, '0', STR_PAD_LEFT);
            $stmt = mysqli_prepare($koneksi, "UPDATE transaksi SET kode_transaksi = ? WHERE id_transaksi = ?");
            mysqli_stmt_bind_param($stmt, "si", $kode_transaksi, $id_transaksi);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // 3. Insert detail transaksi + kurangi stok tiap menu
            foreach ($item_detail as $id_menu => $d) {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_menu, harga_satuan, jumlah, subtotal) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iidid", $id_transaksi, $id_menu, $d['harga'], $d['qty'], $d['subtotal']);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $stmt = mysqli_prepare($koneksi, "UPDATE menu SET stok = stok - ? WHERE id_menu = ?");
                mysqli_stmt_bind_param($stmt, "ii", $d['qty'], $id_menu);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            mysqli_commit($koneksi);
            header("Location: index.php?status=tambah_sukses");
            exit;

        } catch (\Throwable $e) {
            mysqli_rollback($koneksi);
            $errors[] = "Terjadi kesalahan saat menyimpan transaksi. Coba lagi.";
        }
    }
}

// Data buat form
$q_pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan ASC");
$q_menu = mysqli_query($koneksi, "SELECT id_menu, nama_menu, harga, stok FROM menu WHERE status = 'aktif' AND stok > 0 ORDER BY nama_menu ASC");

$menu_list = [];
while ($m = mysqli_fetch_assoc($q_menu)) {
    $menu_list[] = $m;
}

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<div class="uf-page-header">
    <div class="uf-page-eyebrow">Transaksi</div>
    <h1 class="uf-page-title">Transaksi Baru</h1>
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

<?php if (empty($menu_list)): ?>
    <div class="uf-panel">
        <div class="uf-empty-state">
            <i class="bi bi-exclamation-triangle"></i>
            Tidak ada menu aktif dengan stok tersedia. Tambah/aktifkan menu dulu sebelum bikin transaksi.
        </div>
    </div>
<?php else: ?>

<form method="POST" id="formTransaksi">
    <div class="uf-panel mb-3">
        <label class="uf-label">Pelanggan</label>
        <select name="id_pelanggan" class="uf-input" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php mysqli_data_seek($q_pelanggan, 0); while ($p = mysqli_fetch_assoc($q_pelanggan)): ?>
                <option value="<?= $p['id_pelanggan'] ?>" <?= (string)$id_pelanggan_selected === (string)$p['id_pelanggan'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama_pelanggan']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="uf-panel mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="uf-panel-title mb-0">Item Menu</div>
            <button type="button" id="btnTambahItem" class="btn uf-btn-ghost btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Item
            </button>
        </div>

        <div id="itemRows"></div>

        <div class="uf-total-row">
            <span>Total</span>
            <span id="totalDisplay">Rp0</span>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn uf-btn-primary">
            <i class="bi bi-check-lg"></i> Simpan Transaksi
        </button>
        <a href="index.php" class="btn uf-btn-ghost">Batal</a>
    </div>
</form>

<template id="itemRowTemplate">
    <div class="uf-item-row">
        <select name="id_menu[]" class="uf-input uf-item-menu" required>
            <option value="">-- Pilih Menu --</option>
            <?php foreach ($menu_list as $m): ?>
                <option value="<?= $m['id_menu'] ?>" data-harga="<?= $m['harga'] ?>" data-stok="<?= $m['stok'] ?>">
                    <?= htmlspecialchars($m['nama_menu']) ?> — Rp<?= number_format($m['harga'], 0, ',', '.') ?> (stok <?= $m['stok'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="jumlah[]" class="uf-input uf-item-qty" value="1" min="1" required>
        <span class="uf-item-subtotal">Rp0</span>
        <button type="button" class="uf-icon-btn uf-icon-btn-danger uf-item-remove" aria-label="Hapus item">
            <i class="bi bi-trash3"></i>
        </button>
    </div>
</template>

<script>
(function () {
    const itemRows = document.getElementById('itemRows');
    const template = document.getElementById('itemRowTemplate');
    const btnTambah = document.getElementById('btnTambahItem');
    const totalDisplay = document.getElementById('totalDisplay');

    function formatRupiah(angka) {
        return 'Rp' + Math.round(angka).toLocaleString('id-ID');
    }

    function hitungUlangTotal() {
        let total = 0;
        itemRows.querySelectorAll('.uf-item-row').forEach(function (row) {
            const select = row.querySelector('.uf-item-menu');
            const qtyInput = row.querySelector('.uf-item-qty');
            const subtotalEl = row.querySelector('.uf-item-subtotal');

            const option = select.options[select.selectedIndex];
            const harga = option ? parseFloat(option.dataset.harga || 0) : 0;
            const stok = option ? parseInt(option.dataset.stok || 0) : 0;
            let qty = parseInt(qtyInput.value || 0);

            if (stok && qty > stok) {
                qty = stok;
                qtyInput.value = stok;
            }

            const subtotal = harga * qty;
            subtotalEl.textContent = formatRupiah(subtotal);
            total += subtotal;
        });
        totalDisplay.textContent = formatRupiah(total);
    }

    function tambahBaris() {
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.uf-item-row');

        row.querySelector('.uf-item-menu').addEventListener('change', hitungUlangTotal);
        row.querySelector('.uf-item-qty').addEventListener('input', hitungUlangTotal);
        row.querySelector('.uf-item-remove').addEventListener('click', function () {
            row.remove();
            hitungUlangTotal();
        });

        itemRows.appendChild(clone);
    }

    btnTambah.addEventListener('click', tambahBaris);

    // Mulai dengan 1 baris
    tambahBaris();
})();
</script>

<?php endif; ?>

<?php require '../includes/footer.php'; ?>