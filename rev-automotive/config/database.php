<?php
// Konfigurasi Database sesuai port XAMPP (3307)
$host     = '127.0.0.1';
$port     = '3307'; // Port MySQL sesuai XAMPP kamu
$dbname   = 'rev_automotive';
$username = 'root';
$password = ''; // Default XAMPP kosong

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Tampilkan error jika query bermasalah
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil query otomatis berbentuk array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Keamanan ekstra anti SQL Injection
    ];

    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Koneksi ke Database REV AUTOMOTIVE Gagal: " . $e->getMessage());
}
?>
