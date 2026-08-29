<?php

session_start();

$env_path = __DIR__ . '/.env';
if (file_exists($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim(trim($value), '"\'');

            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

$conn = mysqli_connect(
    getenv('DB_SERVER') ?: getenv('DB_SEVER') ?: 'localhost',
    getenv('DB_USERNAME', 'root'),
    getenv('DB_PASSWORD', ''),
    getenv('DB_NAME',  "hafalan_hero"),
);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$sql = "
    CREATE TABLE IF NOT EXISTS `leaderboard` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nama` varchar(100) NOT NULL,
        `xp` int(11) NOT NULL DEFAULT 0,
        `level` int(11) NOT NULL DEFAULT 1,
        `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `nama` (`nama`)
    ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;
";

if (mysqli_query($conn, $sql)) {
    // echo "Koneksi berhasil dan tabel leaderboard siap digunakan.";
} else {
    die("Gagal membuat tabel leaderboard: " . mysqli_error($conn));
}
