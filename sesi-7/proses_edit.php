<?php
session_start();
require_once __DIR__ . '/validasi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

function gagalEdit($id, $pesan) {
    $_SESSION['pesan_edit'] = $pesan;
    header('Location: edit.php?id=' . $id, true, 303);
    exit;
}

$token = $_POST['token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], $token)
) {
    gagalEdit($id, 'Permintaan tidak valid.');
}

$nama = ambilInput($_POST, 'nama');
$harga = ambilInput($_POST, 'harga');
$deskripsi = ambilInput($_POST, 'deskripsi');
$kategori = ambilInput($_POST, 'kategori');
$stok = ambilInput($_POST, 'stok');

$input = compact('nama', 'harga', 'deskripsi', 'kategori', 'stok');
$errors = validasiProduk($input);

if (!empty($errors)) {
    gagalEdit($id, implode(' ', $errors));
}

$gambar = null;

if (isset($_FILES['gambar']) &&
    $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

    $gambar = validasiGambar($_FILES['gambar']);

    if (isset($gambar['error'])) {
        gagalEdit($id, $gambar['error']);
    }
}

require_once __DIR__ . '/koneksi.php';

try {
    $stok = (int)$stok;

    if ($gambar !== null) {

        $mime = $gambar['mime'];
        $blob = null;

        $stmt = $koneksi->prepare(
            'UPDATE produk SET nama=?, harga=?, deskripsi=?,
            kategori=?, stok=?, gambar_mime=?, gambar=?
            WHERE id=?'
        );

        $stmt->bind_param(
            'ssssisbi',
            $nama, $harga, $deskripsi, $kategori,
            $stok, $mime, $blob, $id
        );

        $stmt->send_long_data(6, $gambar['isi']);

    } else {

        $stmt = $koneksi->prepare(
            'UPDATE produk SET nama=?, harga=?, deskripsi=?,
            kategori=?, stok=? WHERE id=?'
        );

        $stmt->bind_param(
            'ssssii',
            $nama, $harga, $deskripsi, $kategori, $stok, $id
        );
    }

    $stmt->execute();
    $berubah = $stmt->affected_rows;
    $stmt->close();

    if ($berubah === 0) {
        $cek = $koneksi->prepare('SELECT id FROM produk WHERE id=?');
        $cek->bind_param('i', $id);
        $cek->execute();

        if (!$cek->get_result()->fetch_assoc()) {
            gagalEdit($id, 'Produk tidak ditemukan.');
        }

        $cek->close();
    }

    $_SESSION['flash'] = [
        'pesan' => $berubah > 0
            ? 'Produk berhasil diperbarui!'
            : 'Tidak ada perubahan pada produk.',
        'jenis' => 'sukses'
    ];

    $koneksi->close();

    header('Location: index.php#daftar', true, 303);
    exit;

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    gagalEdit($id, 'Produk gagal diperbarui.');
}