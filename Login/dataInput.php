<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/Login/registerScreen.php');
}

$name = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$phone = trim((string) ($_POST['phone'] ?? ''));

if ($name === '' || $email === '' || $password === '' || $phone === '') {
    set_flash('error', 'Semua kolom pendaftaran wajib diisi.');
    redirect_to('/Login/registerScreen.php');
}

if (!$conn) {
    set_flash('error', 'Koneksi database mart gagal: ' . $db_error . '. Pastikan MySQL aktif dan database mart sudah dibuat.');
    redirect_to('/Login/registerScreen.php');
}

if (!db_table_exists($conn, 'user')) {
    set_flash('error', 'Tabel user belum ditemukan di database mart. Import file database/mart.sql terlebih dahulu.');
    redirect_to('/Login/registerScreen.php');
}

$check = $conn->prepare('SELECT username FROM user WHERE username = ? LIMIT 1');
if ($check) {
    $check->bind_param('s', $name);
    $check->execute();
    $exists = $check->get_result();
    if ($exists && $exists->num_rows > 0) {
        $check->close();
        $conn->close();
        set_flash('error', 'Username sudah digunakan. Silakan pilih username lain.');
        redirect_to('/Login/registerScreen.php');
    }
    $check->close();
}

$hasRoleColumn = db_column_exists($conn, 'user', 'role');
if ($hasRoleColumn) {
    $role = 'Member';
    $sql = 'INSERT INTO user (username, email, password, phone, role) VALUES (?, ?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('sssss', $name, $email, $password, $phone, $role);
    }
} else {
    $sql = 'INSERT INTO user (username, email, password, phone) VALUES (?, ?, ?, ?)';
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssss', $name, $email, $password, $phone);
    }
}

if (!$stmt) {
    $err = $conn->error;
    $conn->close();
    set_flash('error', 'Gagal menyiapkan pendaftaran: ' . $err);
    redirect_to('/Login/registerScreen.php');
}

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    set_flash('success', 'Akun berhasil dibuat. Silakan masuk menggunakan akun baru Anda.');
    redirect_to('/Login/loginScreen.php');
}

$err = $stmt->error;
$stmt->close();
$conn->close();
set_flash('error', 'Gagal menyimpan akun: ' . $err);
redirect_to('/Login/registerScreen.php');
