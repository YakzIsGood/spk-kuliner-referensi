<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$db   = 'db_spk_kuliner';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

// Migrasi ringan otomatis untuk mendukung akun user reguler & riwayat analisis
try {
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin','user','penilai','pimpinan') NOT NULL DEFAULT 'user'");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS riwayat_analisis (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            nama_calon VARCHAR(150) NOT NULL,
            c1 TINYINT NOT NULL,
            c2 TINYINT NOT NULL,
            c3 TINYINT NOT NULL,
            c4 TINYINT NOT NULL,
            c5 TINYINT NOT NULL,
            vektor_s DOUBLE NOT NULL,
            label_wp VARCHAR(30) NOT NULL,
            prediksi_ai VARCHAR(30) NOT NULL,
            probabilitas_json TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_riwayat_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (Exception $e) {
    // Abaikan jika struktur sudah sesuai
}

function verify_app_password(string $plain, string $stored): bool {
    if (strpos($stored, 'pbkdf2:sha256:') === 0) {
        $parts = explode('$', $stored);
        if (count($parts) === 3) {
            $meta = explode(':', $parts[0]);
            $iterations = isset($meta[2]) ? (int)$meta[2] : 1000000;
            $salt = $parts[1];
            $expected_hex = $parts[2];
            $calc_hex = hash_pbkdf2('sha256', $plain, $salt, $iterations, 64, false);
            return hash_equals($expected_hex, $calc_hex);
        }
    }
    return password_verify($plain, $stored);
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_role(): string {
    return $_SESSION['role'] ?? 'tamu';
}

function is_admin(): bool {
    return current_role() === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_role(array $allowed_roles): void {
    require_login();
    if (!in_array(current_role(), $allowed_roles, true)) {
        header("Location: index.php?err=akses_ditolak");
        exit;
    }
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function format_skala_text(string $text): string {
    $text = str_replace('<', 'kurang dari ', $text);
    $text = str_replace('>', 'lebih dari ', $text);
    $text = str_replace('orang/jam', 'orang per jam', $text);
    return preg_replace('/\s+/', ' ', trim($text));
}