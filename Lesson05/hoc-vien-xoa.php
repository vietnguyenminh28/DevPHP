<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/kho-db.php';
require_once __DIR__ . '/includes/bao-mat.php';

batDauPhien();
yeuCauDangNhap();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Chỉ chấp nhận phương thức POST.');
}

if (!kiemTraCsrf($_POST['csrf'] ?? null)) {
    http_response_code(419);
    exit('Token CSRF không hợp lệ.');
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($id !== false && xoaHocVien($id)) {
    datFlash('ok', 'Đã xóa học viên ' . taoMaHocVien($id) . '.');
} else {
    datFlash('loi', 'Không tìm thấy học viên cần xóa.');
}

header('Location: hoc-vien-ds.php');
exit;