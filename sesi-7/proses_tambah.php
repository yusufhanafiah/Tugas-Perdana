<?php
session_start();
require_once __DIR__ . '/validasi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

// Kembali ke halaman form; input lama dan kesalahan tiap kolom tetap terlihat.
function kembali($pesan, $jenis, $input = [], $errors = []) {
    $_SESSION['flash'] = compact('pesan', 'jenis', 'input', 'errors');
    header('Location: index.php' . ($jenis === 'sukses' ? '#daftar' : '#tambah'), true, 303);
    exit;
}

if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    kembali('Ukuran kiriman terlalu besar. Gunakan gambar maksimal 2 MB.', 'gagal');
}

$token = ambilInput($_POST, 'token');
if (empty($_SESSION['token']) || !hash_equals($_SESSION['token'], $token)) {
    kembali('Form tidak valid. Silakan isi ulang.', 'gagal');
}

// 1. Deklarasi variabel dan pemrosesan form dengan metode POST.
$nama = ambilInput($_POST, 'nama');
$harga = ambilInput($_POST, 'harga');
$deskripsi = ambilInput($_POST, 'deskripsi');
$kategori = ambilInput($_POST, 'kategori');
$stok = ambilInput($_POST, 'stok');
$input = compact('nama', 'harga', 'deskripsi', 'kategori', 'stok');

// 2. Validasi semua kolom sebelum penyimpanan.
$errors = validasiProduk($input);
$gambar = validasiGambar($_FILES['gambar'] ?? null);
if (isset($gambar['error'])) {
    $errors['gambar'] = $gambar['error'];
}

if (count($errors) > 0) {
    kembali('Periksa kolom yang ditandai merah sebelum menyimpan produk.', 'gagal', $input, $errors);
} else {
    // 3. Simpan dengan prepared statement MySQL (melindungi dari SQL injection).
    require_once __DIR__ . '/koneksi.php';
    try {
        $stokInt = (int) $stok;
        $mime = $gambar['mime'];
        $blob = null;
        $stmt = $koneksi->prepare(
            'INSERT INTO produk (nama, harga, deskripsi, kategori, stok, gambar_mime, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssisb', $nama, $harga, $deskripsi, $kategori, $stokInt, $mime, $blob);
        $stmt->send_long_data(6, $gambar['isi']);
        $stmt->execute();
        $stmt->close();
        $koneksi->close();
        kembali('Produk berhasil ditambahkan ke database!', 'sukses');
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        kembali('Produk belum berhasil disimpan. Periksa database dan pilih ulang gambar.', 'gagal', $input);
    }
}
