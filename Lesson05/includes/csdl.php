<?php
const DB_HOST_MAC_DINH = '127.0.0.1';
const DB_TEN_MAC_DINH = 'qltt';

function ketNoi(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('QLTT_DB_HOST') ?: DB_HOST_MAC_DINH;
    $ten = getenv('QLTT_DB_NAME') ?: DB_TEN_MAC_DINH;
    $user = getenv('QLTT_DB_USER') ?: 'root';
    $matKhau = getenv('QLTT_DB_PASS');
    $matKhau = $matKhau === false ? '123456' : $matKhau;

    $dsn = "mysql:host={$host};dbname={$ten};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $matKhau, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}