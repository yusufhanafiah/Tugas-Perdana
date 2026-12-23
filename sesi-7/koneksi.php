<?php
// Pengaturan standar XAMPP. Ubah password/port bila diperlukan.
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'evo_market_sesi7_final';
$port = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($host, $user, $password, $database, $port);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(503);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan evo_market_sesi7.sql sudah diimpor ke phpMyAdmin. Periksa koneksi.php.');
}
