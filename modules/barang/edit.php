<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo '<section class="panel"><h2>ID barang tidak valid</h2><a href="index.php?page=barang/list">Kembali</a></section>';
    return;
}

$stmt = mysqli_prepare($conn, 'SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    http_response_code(404);
    echo '<section class="panel"><h2>Data barang tidak ditemukan</h2><a href="index.php?page=barang/list">Kembali</a></section>';
    return;
}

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
        setFlash('error', 'Periksa kembali data barang yang dimasukkan.');
        header('Location: index.php?page=barang/edit&id=' . $id);
        exit;
    }

    try {
        $gambarBaru = uploadGambar($_FILES['file_gambar'] ?? []);
        if ($gambarBaru !== null) {
            $update = mysqli_prepare($conn, 'UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=? WHERE id_barang=?');
            mysqli_stmt_bind_param($update, 'ssddisi', $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambarBaru, $id);
        } else {
            $update = mysqli_prepare($conn, 'UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=? WHERE id_barang=?');
            mysqli_stmt_bind_param($update, 'ssddii', $nama, $kategori, $hargaJual, $hargaBeli, $stok, $id);
        }
        mysqli_stmt_execute($update);
        setFlash('success', 'Data barang berhasil diperbarui.');
        redirect('barang/list');
    } catch (Throwable $e) {
        error_log($e->getMessage());
        setFlash('error', 'Data barang gagal diperbarui.');
        header('Location: index.php?page=barang/edit&id=' . $id);
        exit;
    }
}
?>
<section class="panel">
    <h2>Ubah Barang</h2>
    <form method="post" action="index.php?page=barang/edit&id=<?= (int) $id ?>" enctype="multipart/form-data" class="form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Nama Barang
            <input type="text" name="nama" value="<?= e($data['nama']) ?>" required>
        </label>
        <label>Kategori
            <select name="kategori" required>
                <?php foreach (['Komputer', 'Elektronik', 'Hand Phone'] as $kategori): ?>
                    <option value="<?= e($kategori) ?>" <?= $data['kategori'] === $kategori ? 'selected' : '' ?>><?= e($kategori) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Harga Jual
            <input type="number" name="harga_jual" min="0" step="0.01" value="<?= e($data['harga_jual']) ?>" required>
        </label>
        <label>Harga Beli
            <input type="number" name="harga_beli" min="0" step="0.01" value="<?= e($data['harga_beli']) ?>" required>
        </label>
        <label>Stok
            <input type="number" name="stok" min="0" step="1" value="<?= e($data['stok']) ?>" required>
        </label>
        <label>Ganti Gambar (kosongkan jika tidak ingin mengganti)
            <input type="file" name="file_gambar" accept="image/jpeg,image/png,image/gif,image/webp">
        </label>
        <?php if (!empty($data['gambar'])): ?>
            <p>Gambar saat ini:</p><img class="product-image" src="<?= e($data['gambar']) ?>" alt="<?= e($data['nama']) ?>">
        <?php endif; ?>
        <div class="form-actions">
            <button class="button" type="submit">Simpan Perubahan</button>
            <a class="button button-secondary" href="index.php?page=barang/list">Kembali</a>
        </div>
    </form>
</section>
