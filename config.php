<?php
// config.php

// Pengaturan Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // Ganti jika pakai user lain
define('DB_PASS', '');               // Ganti dengan password Anda
define('DB_NAME', 'db_anime_tracker');

// Mengatur mode error agar tampilkan error yang jelas saat development
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Membuat koneksi menggunakan OOP MySQLi
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4"); // Pastikan charset mendukung UTF-8 termasuk emoji
} catch (mysqli_sql_exception $e) {
    // Jika gagal, tampilkan pesan error yang ramah
    http_response_code(500);
    die(json_encode([
        "success" => false,
        "message" => "Koneksi database gagal.",
        "error" => $e->getMessage()
    ]));
}
?>
