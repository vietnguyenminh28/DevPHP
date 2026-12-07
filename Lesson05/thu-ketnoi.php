<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/csdl.php';

try {
    $pdo = ketNoi();
} catch (PDOException $e) {
    exit('Không kết nối được CSDL: kiểm tra MySQL đã chạy và tài khoản trong includes/csdl.php' . PHP_EOL);
}

echo 'MySQL ' . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . PHP_EOL;

foreach (['khoa_hoc', 'lop_hoc', 'hoc_vien', 'tai_khoan'] as $bang) {
    echo str_pad($bang, 10) . $pdo->query("SELECT COUNT(*) FROM {$bang}")->fetchColumn() . PHP_EOL;
}