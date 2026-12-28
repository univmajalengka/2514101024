<?php
// Pengaturan koneksi MySQL (default XAMPP / Laragon)
$DB_HOST = 'sql300.infinityfree.com';
$DB_USER = 'if0_43791843';
$DB_PASS = 'Kuya550550';
$DB_NAME = 'if0_43791843_gamehunt_station';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'error' => 'Koneksi MySQL gagal. Pastikan MySQL aktif dan database.sql sudah diimport. Detail: ' . $e->getMessage()
    ]);
    exit;
}
