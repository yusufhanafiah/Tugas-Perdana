<?php
session_start();
require_once __DIR__ . '/validasi.php';
require_once __DIR__ . '/koneksi.php';

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function rupiah($harga) {
    $angka = (float)$harga;
    return 'Rp' . number_format($angka, floor($angka) === $angka ? 0 : 2, ',', '.');
}

$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);
$pesan = $flash['pesan'] ?? '';
$jenis = $flash['jenis'] ?? '';
$input = $flash['input'] ?? [];
$errors = $flash['errors'] ?? [];

function lama($kolom) {
    global $input;
    return aman($input[$kolom] ?? '');
}
function kelas($kolom) {
    global $errors;
    return 'form-control' . (isset($errors[$kolom]) ? ' is-invalid' : '');
}
function atributError($kolom, $hint = '') {
    global $errors;
    $described = trim($hint . ' ' . $kolom . '-error');
    return 'aria-describedby="' . aman($described) . '" aria-invalid="' . (isset($errors[$kolom]) ? 'true' : 'false') . '"';
}
function pesanError($kolom) {
    global $errors;
    echo '<small class="field-error" id="' . aman($kolom) . '-error"' .
        (isset($errors[$kolom]) ? '' : ' hidden') . '>' . aman($errors[$kolom] ?? '') . '</small>';
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
$hasil = $koneksi->query('SELECT id, nama, harga, deskripsi, kategori, stok, (gambar IS NOT NULL) AS ada_gambar FROM produk ORDER BY id DESC');
$jumlah = $hasil->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Form input produk dengan validasi PHP dan MySQL Evo Market.">
    <title>Evo Market | Kelola Produk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="shell nav-inner">
        <a class="brand" href="index.php" aria-label="Evo Market"><img src="assets/logo-evo-market.png" alt="Logo Evo Market"></a>
        <nav aria-label="Menu utama"><a href="#tambah">Tambah Produk</a><a href="#daftar">Daftar Produk</a></nav>
    </div>
</header>
<main class="shell">
    <section class="hero">
        <div><p class="eyebrow">INVENTORI</p><h1>Kelola produk</h1>
        <p>Tambahkan produk baru dan lihat daftar produk.</p></div>
        <div class="stat"><span>Total produk</span><strong><?= aman($jumlah) ?></strong><small>Produk tersimpan</small></div>
    </section>
    <div class="workspace">
        <section id="tambah" class="panel">
            <h2>Tambah produk</h2>
            <p class="muted">Semua kolom wajib diisi.</p>
            <?php if ($jenis === 'gagal'): ?>
                <div class="notice error" role="alert"><?= aman($pesan) ?></div>
                <?php if (!isset($errors['gambar']) && !empty($input)): ?><p class="muted">Demi keamanan browser, pilih ulang file gambar sebelum menyimpan.</p><?php endif; ?>
            <?php endif; ?>
            <!-- novalidate: PHP mengembalikan semua pesan kesalahan di bawah kolom terkait. -->
            <form action="proses_tambah.php" method="post" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="token" value="<?= aman($_SESSION['token']) ?>">
                <div class="field">
                    <label for="nama">Nama produk</label>
                    <input class="<?= kelas('nama') ?>" id="nama" name="nama" type="text" maxlength="150" placeholder="Contoh: Nastar Klasik" value="<?= lama('nama') ?>" <?= atributError('nama') ?> required>
                    <?php pesanError('nama'); ?>
                </div>
                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input class="<?= kelas('harga') ?>" id="harga" name="harga" type="number" min="0" max="999999999.99" step="0.01" placeholder="Contoh: 80000" value="<?= lama('harga') ?>" <?= atributError('harga','harga-hint') ?> required>
                    <small id="harga-hint">Harga tidak boleh negatif; maksimal dua angka desimal.</small>
                    <?php pesanError('harga'); ?>
                </div>
                <div class="field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea class="<?= kelas('deskripsi') ?>" id="deskripsi" name="deskripsi" rows="4" maxlength="1000" placeholder="Jelaskan produk secara singkat" <?= atributError('deskripsi') ?> required><?= lama('deskripsi') ?></textarea>
                    <?php pesanError('deskripsi'); ?>
                </div>
                <div class="field">
                    <label for="kategori">Kategori produk</label>
                    <select class="<?= kelas('kategori') ?>" id="kategori" name="kategori" <?= atributError('kategori') ?> required>
                        <option value="">Pilih kategori</option>
                        <?php foreach (kategoriProduk() as $kategori): ?>
                        <option value="<?= aman($kategori) ?>" <?= ($input['kategori'] ?? '') === $kategori ? 'selected' : '' ?>><?= aman($kategori) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php pesanError('kategori'); ?>
                </div>
                <div class="field">
                    <label for="gambar">Gambar produk</label>
                    <input class="<?= kelas('gambar') ?>" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" <?= atributError('gambar','gambar-hint') ?> required>
                    <small id="gambar-hint">JPG, PNG, atau WebP. Maksimal 2 MB.</small>
                    <?php pesanError('gambar'); ?>
                </div>
                <div class="field">
                    <label for="stok">Stok produk</label>
                    <input class="<?= kelas('stok') ?>" id="stok" name="stok" type="number" min="0" max="999999999" step="1" placeholder="Contoh: 20" value="<?= lama('stok') ?>" <?= atributError('stok') ?> required>
                    <?php pesanError('stok'); ?>
                </div>
                <button class="save-button" type="submit"><span aria-hidden="true">+</span> Simpan produk</button>
            </form>
        </section>
        <section id="daftar" class="panel records">
            <h2>Daftar produk</h2><p class="muted">Data terbaru dari database MySQL.</p>
            <?php if ($jenis === 'sukses'): ?><div class="notice success" role="status"><?= aman($pesan) ?></div><?php endif; ?>
                <?php if ($jenis === 'gagal-hapus'): ?>
    <div class="notice error" role="alert">
        <?= aman($pesan) ?>
    </div>
<?php endif; ?>
            <div class="table-responsive">
            <table class="table">
<thead>
    <tr>
        <th scope="col">Produk</th>
        <th scope="col">Harga</th>
        <th scope="col">Aksi</th>
    </tr>
</thead>
                <tbody>
                    <?php if ($jumlah === 0): ?>
                        <tr><td colspan="3" class="empty">Belum ada produk.</td></tr>
                    <?php else: ?>
                        <?php while ($produk = $hasil->fetch_assoc()): ?>
                            <tr><td><div class="product-info">
                                <?php if ($produk['ada_gambar']): ?>
                                    <img class="product-image" src="gambar.php?id=<?= aman($produk['id']) ?>" alt="" loading="lazy">
                                <?php else: ?>
                                    <span class="product-placeholder" aria-hidden="true">E</span>
                                <?php endif; ?>
                                <div><strong><?= aman($produk['nama']) ?></strong><small><?= aman($produk['deskripsi']) ?></small><small class="stock"><?= aman($produk['kategori']) ?> · Stok: <?= aman($produk['stok'] ?? '—') ?></small></div>
   </div></td>
<td class="price"><?= aman(rupiah($produk['harga'])) ?></td>
<td>
    <a href="edit.php?id=<?= aman($produk['id']) ?>"
       style="display:inline-block;background:#ffc107;color:#212529;padding:8px 12px;border-radius:5px;text-decoration:none;margin-bottom:5px;">
        Edit
    </a>

    <form action="proses_hapus.php" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">

        <input type="hidden" name="id"
               value="<?= aman($produk['id']) ?>">

        <input type="hidden" name="token"
               value="<?= aman($_SESSION['token']) ?>">

        <button type="submit"
                style="background:#dc3545;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;">
            Hapus
        </button>

    </form>
</td>
</tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </section>
    </div>
    <footer>Evo Market · Yusuf Hanafiah · Tugas PHP &amp; MySQL — Sesi 7</footer>
</main>
</body>
</html>
<?php $koneksi->close(); ?>
