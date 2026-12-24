<?php
session_start();

function kembali($pesan, $jenis) {
    $_SESSION['flash'] = [
        'pesan' => $pesan,
        'jenis' => $jenis
    ];

    header('Location: index.php#daftar', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

$token = $_POST['token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], $token)
) {
    kembali('Permintaan tidak valid.', 'gagal-hapus');
}

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$id) {
    kembali('ID produk tidak valid.', 'gagal-hapus');
}

require_once __DIR__ . '/koneksi.php';

try {
    $stmt = $koneksi->prepare(
        'DELETE FROM produk WHERE id = ?'
    );

    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        kembali('Produk berhasil dihapus!', 'sukses');
    }

    kembali('Produk tidak ditemukan.', 'gagal-hapus');

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    kembali('Produk gagal dihapus.', 'gagal-hapus');
}