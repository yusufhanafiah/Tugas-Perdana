<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/validasi.php';

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $koneksi->prepare(
    'SELECT id, nama, harga, deskripsi, kategori, stok,
    (gambar IS NOT NULL) AS ada_gambar
    FROM produk WHERE id = ?'
);

$stmt->bind_param('i', $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$pesan = $_SESSION['pesan_edit'] ?? '';
unset($_SESSION['pesan_edit']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk | Evo Market</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<main class="shell">
    <section class="panel" style="max-width:650px;margin:30px auto;">

        <h2>Edit Produk</h2>
        <p class="muted">Perbarui informasi produk Evo Market.</p>

        <?php if ($pesan !== ''): ?>
            <div class="notice error" role="alert"><?= aman($pesan) ?></div>
        <?php endif; ?>

        <form action="proses_edit.php" method="POST"
              enctype="multipart/form-data">

            <input type="hidden" name="id"
                   value="<?= aman($produk['id']) ?>">

            <input type="hidden" name="token"
                   value="<?= aman($_SESSION['token']) ?>">

            <div class="field">
                <label>Nama produk</label>
                <input class="form-control" type="text" name="nama"
                       maxlength="150" required
                       value="<?= aman($produk['nama']) ?>">
            </div>

            <div class="field">
                <label>Harga (Rp)</label>
                <input class="form-control" type="number" name="harga"
                       min="0" max="999999999.99" step="0.01" required
                       value="<?= aman($produk['harga']) ?>">
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea class="form-control" name="deskripsi"
                          maxlength="1000" rows="4" required><?= aman($produk['deskripsi']) ?></textarea>
            </div>

            <div class="field">
                <label>Kategori produk</label>
                <select class="form-control" name="kategori" required>
                    <?php foreach (kategoriProduk() as $kategori): ?>
                        <option value="<?= aman($kategori) ?>"
                            <?= $produk['kategori'] === $kategori ? 'selected' : '' ?>>
                            <?= aman($kategori) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Gambar produk</label>

                <?php if ($produk['ada_gambar']): ?>
                    <img src="gambar.php?id=<?= aman($id) ?>"
                         alt="Gambar produk" width="100">
                <?php endif; ?>

                <input class="form-control" type="file" name="gambar"
                       accept="image/jpeg,image/png,image/webp">
                <small>Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <div class="field">
                <label>Stok produk</label>
                <input class="form-control" type="number" name="stok"
                       min="0" max="999999999" step="1" required
                       value="<?= aman($produk['stok'] ?? '') ?>">
            </div>

            <button class="save-button" type="submit">
                Simpan Perubahan
            </button>

            <p style="margin-top:15px;">
                <a href="index.php#daftar">← Kembali ke daftar produk</a>
            </p>
        </form>

    </section>
</main>

</body>
</html>