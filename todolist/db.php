<?php
/**
 * Fungsi untuk mengambil variabel dari file .env secara manual
 */
function loadEnv($path) {
    if (!file_exists($path)) return;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Abaikan komentar
        if (strpos(trim($line), '#') === 0) continue;

        // Pisahkan key=value
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . "=" . trim($value));
    }
}

// Memanggil file .env yang ada di folder induk
loadEnv(__DIR__ . '/../.env'); 

// Mengambil kredensial dari environment variable
$host    = getenv('DB_HOST');
$db      = getenv('DB_NAME');
$user    = getenv('DB_USER');
$pass    = getenv('DB_PASS');
$charset = 'utf8mb4';

// Konfigurasi Koneksi PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Munculkan error jika query salah
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil data berupa array
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Gunakan fitur asli MySQL
];

try {
     // Menghubungkan ke database
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Jika gagal, hentikan program dan beri pesan
     die("Koneksi Database Gagal: " . $e->getMessage());
}
?>