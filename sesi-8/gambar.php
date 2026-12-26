<?php
// Logo asli dari aset sesi 7; tidak perlu menduplikasi file.
if (isset($_GET['logo'])) {
    $logo = __DIR__ . '/../sesi-7/assets/logo-evo-market.png';
    if (!is_file($logo)) { http_response_code(404); exit; }
    header('Content-Type: image/png');
    header('X-Content-Type-Options: nosniff');
    readfile($logo);
    exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/koneksi.php';
$stmt = $koneksi->prepare('SELECT gambar_mime, gambar FROM produk WHERE id = ? AND gambar IS NOT NULL');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($mime, $gambar);
if (!$stmt->fetch() || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . strlen($gambar));
echo $gambar;
$stmt->close();
$koneksi->close();
