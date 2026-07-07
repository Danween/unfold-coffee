<?php
// Menentukan menu aktif berdasarkan folder saat ini
$current = basename(dirname($_SERVER['SCRIPT_NAME']));
if ($current === 'unfold-coffee') {
    $current = 'dashboard';
}

function uf_nav_active($key, $current) {
    return $key === $current ? 'active' : '';
}

$uf_menus = [
    ['key' => 'dashboard',  'label' => 'Dashboard',  'icon' => 'bi-grid-1x2',      'url' => 'index.php'],
    ['key' => 'menu',       'label' => 'Menu Kopi',  'icon' => 'bi-cup-hot',       'url' => 'menu/index.php'],
    ['key' => 'pelanggan',  'label' => 'Pelanggan',  'icon' => 'bi-people',        'url' => 'pelanggan/index.php'],
    ['key' => 'transaksi',  'label' => 'Transaksi',  'icon' => 'bi-receipt',       'url' => 'transaksi/index.php'],
    ['key' => 'laporan',    'label' => 'Laporan',    'icon' => 'bi-bar-chart-line','url' => 'laporan/index.php'],
];
?>
<!-- Sidebar (desktop) -->
<aside class="uf-sidebar">
    <div class="uf-brand">
        <span class="uf-brand-mark" aria-hidden="true">
            <svg viewBox="0 0 40 40" width="20" height="20">
                <path d="M8 16h20v9a8 8 0 0 1-8 8h-4a8 8 0 0 1-8-8v-9Z" fill="none" stroke="currentColor" stroke-width="2"/>
                <path d="M28 18h3a4 4 0 0 1 0 8h-3" fill="none" stroke="currentColor" stroke-width="2"/>
            </svg>
        </span>
        <div>
            <div class="uf-brand-name">Unfold Coffee</div>
            <div class="uf-brand-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="uf-nav">
        <?php foreach ($uf_menus as $m): ?>
        <a href="<?= $base_url . $m['url'] ?>" class="uf-nav-link <?= uf_nav_active($m['key'], $current) ?>">
            <i class="bi <?= $m['icon'] ?>"></i> <span><?= $m['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>

    <div class="uf-sidebar-footer">
        <i class="bi bi-cup-straw"></i> <span>Unfold Coffee &copy; <?= date('Y') ?></span>
    </div>
</aside>

<!-- Bottom tab bar (mobile) -->
<nav class="uf-bottom-nav">
    <?php foreach ($uf_menus as $m): ?>
    <a href="<?= $base_url . $m['url'] ?>" class="uf-bottom-nav-link <?= uf_nav_active($m['key'], $current) ?>" aria-label="<?= $m['label'] ?>">
        <i class="bi <?= $m['icon'] ?>"></i>
    </a>
    <?php endforeach; ?>
</nav>

<div class="uf-main">