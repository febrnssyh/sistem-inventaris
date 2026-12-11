<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/Login/loginScreen.php');
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    set_flash('error', 'Username dan password wajib diisi.');
    redirect_to('/Login/loginScreen.php');
}

if (!$conn) {
    set_flash('error', 'Koneksi database mart gagal: ' . $db_error . '. Pastikan MySQL aktif dan database mart sudah dibuat.');
    redirect_to('/Login/loginScreen.php');
}

if (!db_table_exists($conn, 'user')) {
    set_flash('error', 'Tabel user belum ditemukan di database mart. Import file database/mart.sql terlebih dahulu.');
    redirect_to('/Login/loginScreen.php');
}

$stmt = $conn->prepare('SELECT * FROM user WHERE username = ? LIMIT 1');
if (!$stmt) {
    set_flash('error', 'Gagal memproses autentikasi: ' . $conn->error);
    redirect_to('/Login/loginScreen.php');
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

$authenticated = false;
if ($row) {
    $storedPassword = (string) ($row['password'] ?? '');
    if ($storedPassword === $password || password_verify($password, $storedPassword)) {
        $authenticated = true;
    }
}

if (!$authenticated) {
    $conn->close();
    set_flash('error', 'Username atau password tidak sesuai. Silakan periksa kembali.');
    redirect_to('/Login/loginScreen.php');
}

session_regenerate_id(true);
$_SESSION['username'] = (string) $row['username'];
$_SESSION['role'] = (string) ($row['role'] ?? 'Member');
if (isset($row['id'])) {
    $_SESSION['user_id'] = (int) $row['id'];
}
$conn->close();

if ($_SESSION['role'] === 'Administrator') {
    redirect_to('/Admin/index.php');
}

redirect_to('/Member/index.php');
