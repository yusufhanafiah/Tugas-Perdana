<?php
// Fungsi PHP dasar: variabel, operator, kondisi if-else dan validasi data.
function kategoriProduk() {
    return ['Kue Kering', 'Makanan', 'Minuman', 'Es Krim', 'Smoothies', 'Jus', 'Lainnya'];
}

function ambilInput($data, $namaKolom) {
    return isset($data[$namaKolom]) && is_string($data[$namaKolom])
        ? trim($data[$namaKolom]) : '';
}

function validasiProduk($data) {
    $errors = [];
    if ($data['nama'] === '') {
        $errors['nama'] = 'Masukkan nama produk.';
    } elseif (mb_strlen($data['nama'], 'UTF-8') > 150) {
        $errors['nama'] = 'Nama maksimal 150 karakter.';
    }
    if (!preg_match('/^\d+(\.\d{1,2})?$/D', $data['harga']) || (float)$data['harga'] > 999999999.99) {
        $errors['harga'] = 'Masukkan harga tidak negatif dengan maksimal dua angka desimal.';
    }
    if ($data['deskripsi'] === '') {
        $errors['deskripsi'] = 'Masukkan deskripsi produk.';
    } elseif (mb_strlen($data['deskripsi'], 'UTF-8') > 1000) {
        $errors['deskripsi'] = 'Deskripsi maksimal 1000 karakter.';
    }
    if (!in_array($data['kategori'], kategoriProduk(), true)) {
        $errors['kategori'] = 'Pilih kategori produk.';
    }
    if (!preg_match('/^\d+$/D', $data['stok']) || (float)$data['stok'] > 999999999) {
        $errors['stok'] = 'Masukkan stok berupa bilangan bulat yang tidak negatif.';
    }
    return $errors;
}

function validasiGambar($file) {
    $errorDefault = 'Pilih gambar JPG, PNG, atau WebP maksimal 2 MB.';
    if (!is_array($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => 'Pilih gambar produk.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_string($file['tmp_name'])
        || !is_uploaded_file($file['tmp_name'])) {
        return ['error' => 'Gambar gagal diunggah. Pilih ulang gambar maksimal 2 MB.'];
    }
    $size = filesize($file['tmp_name']);
    if ($size === false || $size < 1 || $size > 2 * 1024 * 1024) {
        return ['error' => $errorDefault];
    }
    $info = @getimagesize($file['tmp_name']);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!$info || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
        || ($info['mime'] ?? '') !== $mime) {
        return ['error' => $errorDefault];
    }
    $isi = file_get_contents($file['tmp_name']);
    if ($isi === false) {
        return ['error' => 'Gambar tidak bisa dibaca. Pilih ulang gambar.'];
    }
    return ['mime' => $mime, 'isi' => $isi];
}
