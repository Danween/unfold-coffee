<?php
/**
 * Header - Unfold Coffee
 * Ganti $base_url sesuai lokasi project.
 * Lokal (XAMPP)   : "/unfold-coffee/"
 * Hosting (cPanel): "/"  (kalau project ada di root domain)
 */
$base_url = "/unfold-coffee/";

if (!isset($page_title)) {
    $page_title = "Dashboard";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> - Unfold Coffee</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom Style -->
    <link rel="stylesheet" href="<?= $base_url ?>assets/style.css">
</head>
<body>

<div class="uf-app">