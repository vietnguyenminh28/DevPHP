<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/kho-db.php';

chuyenLop(1, 'FEND-K12');
echo 'Sau lần 1: ' . layHocVienTheoId(1)['lop'] . PHP_EOL;

try {
    chuyenLop(1, 'KHONG-CO');
} catch (RuntimeException $e) {
    echo 'Lần 2 bị từ chối, lớp hiện tại: ' . layHocVienTheoId(1)['lop'] . PHP_EOL;
}
echo 'Số dòng nhật ký: ' . ketNoi()->query('SELECT COUNT(*) FROM nhat_ky')->fetchColumn() . PHP_EOL;
chuyenLop(1, 'PLFD-K07'); // trả về lớp cũ