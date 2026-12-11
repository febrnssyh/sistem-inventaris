<?php
declare(strict_types=1);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'mart';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($host, $user, $pass, $db);
$db_error = null;

if (!$conn) {
    $db_error = mysqli_connect_error() ?: 'Tidak dapat terhubung ke database mart.';
    $conn = null;
} else {
    mysqli_set_charset($conn, 'utf8mb4');
}

function db_table_exists(?mysqli $conn, string $tableName): bool
{
    if (!$conn) {
        return false;
    }
    $safe = mysqli_real_escape_string($conn, $tableName);
    $res = @mysqli_query($conn, "SHOW TABLES LIKE '{$safe}'");
    return $res !== false && mysqli_num_rows($res) > 0;
}

function db_column_exists(?mysqli $conn, string $tableName, string $columnName): bool
{
    if (!$conn || !db_table_exists($conn, $tableName)) {
        return false;
    }
    $safeTable = str_replace('`', '', $tableName);
    $safeCol = mysqli_real_escape_string($conn, $columnName);
    $res = @mysqli_query($conn, "SHOW COLUMNS FROM `{$safeTable}` LIKE '{$safeCol}'");
    return $res !== false && mysqli_num_rows($res) > 0;
}
