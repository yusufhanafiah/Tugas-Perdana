<?php
// Gunakan database yang telah dibuat pada sesi 7.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli('localhost', 'root', '', 'evo_market_sesi7_final', 3306);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(503);
    exit('Koneksi gagal. Pastikan MySQL/MariaDB aktif dan pengaturan koneksi.php sesuai dengan EnvKit.');
}