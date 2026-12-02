<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/bao-mat.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !kiemTraCsrf($_POST['csrf'] ?? null)) {
    http_response_code(405);
    exit('Yêu cầu không hợp lệ.');
}

dangXuat();
batDauPhien();
datFlash('ok', 'Bạn đã đăng xuất.');
header('Location: dang-nhap.php');
exit;