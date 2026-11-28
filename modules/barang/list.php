<?php
$result = mysqli_query($conn, 'SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar FROM data_barang ORDER BY id_barang DESC');
?>
<section class="panel">
    <div class="section-heading">
        <h2>Data Barang</h2>
        <a class="button" href="index.php?page=barang/add">+ Tambah Barang</a>
    </div>

    <?php if (!$result): ?>
        <p class="alert alert-error">Data barang gagal dimuat.</p>
    <?php elseif (mysqli_num_rows($result) === 0): ?>
        <p>Belum ada data barang.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th><th>Nama Barang</th><th>Kategori</th>
                        <th>Harga Jual</th><th>Harga Beli</th><th>Stok</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['gambar'])): ?>
                                <img class="product-image" src="<?= e($row['gambar']) ?>" alt="<?= e($row['nama']) ?>">
                            <?php else: ?>
                                <span class="muted">Tidak ada gambar</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($row['nama']) ?></td>
                        <td><?= e($row['kategori']) ?></td>
                        <td><?= e(formatRupiah($row['harga_jual'])) ?></td>
                        <td><?= e(formatRupiah($row['harga_beli'])) ?></td>
                        <td><?= e($row['stok']) ?></td>
                        <td class="actions">
                            <a class="button button-small" href="index.php?page=barang/edit&id=<?= (int) $row['id_barang'] ?>">Ubah</a>
                            <form method="post" action="index.php?page=barang/delete" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id_barang'] ?>">
                                <button class="button button-danger button-small" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
