<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "evo_market";
$port = 3306;

$koneksi = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

$koneksi->set_charset("utf8mb4");


?>