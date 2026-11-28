<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Data Barang</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <header class="site-header">
        <div>
            <h1>Manajemen Data Barang</h1>
            <p>Aplikasi CRUD PHP Modular</p>
        </div>
    </header>
    <nav class="navigation">
        <a class="<?= ($_GET['page'] ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
        <a class="<?= ($_GET['page'] ?? '') === 'barang/list' ? 'active' : '' ?>" href="index.php?page=barang/list">Data Barang</a>
        <a class="<?= ($_GET['page'] ?? '') === 'barang/add' ? 'active' : '' ?>" href="index.php?page=barang/add">Tambah Barang</a>
    </nav>
    <main>
        <?php showFlash(); ?>
