<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $hargaJual = filter_var($_POST['harga_jual'] ?? null, FILTER_VALIDATE_FLOAT);
    $hargaBeli = filter_var($_POST['harga_beli'] ?? null, FILTER_VALIDATE_FLOAT);
    $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

    if ($nama === '' || !in_array($kategori, ['Komputer', 'Elektronik', 'Hand Phone'], true)
        || $hargaJual === false || $hargaBeli === false || $stok === false
        || $hargaJual < 0 || $hargaBeli < 0 || $stok < 0) {
        setFlash('error', 'Periksa kembali data barang. Semua kolom wajib diisi dengan nilai yang benar.');
        redirect('barang/add');
    }

    try {
        $gambar = uploadGambar($_FILES['file_gambar'] ?? []);
        $stmt = mysqli_prepare($conn, 'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssddis', $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        mysqli_stmt_execute($stmt);
        setFlash('success', 'Data barang berhasil ditambahkan.');
        redirect('barang/list');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        setFlash('error', 'Data barang gagal ditambahkan. Periksa input dan folder gambar.');
        redirect('barang/add');
    }
}
?>
<section class="panel">
    <h2>Tambah Barang</h2>
    <form method="post" action="index.php?page=barang/add" enctype="multipart/form-data" class="form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Nama Barang
            <input type="text" name="nama" required>
        </label>
        <label>Kategori
            <select name="kategori" required>
                <option value="">Pilih kategori</option>
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </label>
        <label>Harga Jual
            <input type="number" name="harga_jual" min="0" step="0.01" required>
        </label>
        <label>Harga Beli
            <input type="number" name="harga_beli" min="0" step="0.01" required>
        </label>
        <label>Stok
            <input type="number" name="stok" min="0" step="1" required>
        </label>
        <label>File Gambar (maksimal 2 MB)
            <input type="file" name="file_gambar" accept="image/jpeg,image/png,image/gif,image/webp">
        </label>
        <div class="form-actions">
            <button class="button" type="submit">Simpan</button>
            <a class="button button-secondary" href="index.php?page=barang/list">Kembali</a>
        </div>
    </form>
</section>
