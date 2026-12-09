<?php

declare(strict_types=1);

require_once __DIR__ . '/src/HocVien.php';
require_once __DIR__ . '/src/KhoaHoc.php';
require_once __DIR__ . '/src/XepLoai.php';
require_once __DIR__ . '/src/TrangThaiLop.php';
$an = new HocVien(1, 'Nguyễn Văn An', null, 2006, 'PLFD-K07', 78, 85.5);
echo $an->maHocVien(), ' ', $an->hoTen, ' tổng kết ', $an->tongKet(), "\n";

try {
    $an->capNhatDiem(120, 80);
} catch (InvalidArgumentException $e) {
    echo 'Lỗi: ', $e->getMessage(), "\n";
}

try {
    $an->hoTen = 'Người khác';
} catch (Error $e) {
    echo 'Lỗi: ', $e->getMessage(), "\n";
}

echo "\n--- Thử lớp KhoaHoc ---\n";

$plfd = KhoaHoc::tuMang([
    'ma'     => 'PLFD',
    'ten'    => 'Lập trình Fullstack',
    'soGio'  => 376,
    'hocPhi' => 12_500_000,
]);

echo 'Đơn giá/giờ: ', number_format($plfd->donGiaMotGio(), 2, ',', '.'), " đ/giờ\n";
echo 'Tiền giảm: ', number_format($plfd->tienGiam(true), 0, ',', '.'), " đ\n";
echo 'Tổng phải đóng: ', number_format($plfd->tongPhaiDong(true), 0, ',', '.'), " đ\n";

try {
    new KhoaHoc('X', 'Thử', 0, 100);
} catch (InvalidArgumentException $e) {
    echo 'Lỗi: ', $e->getMessage(), "\n";
}

echo "\n--- Thử Enum ---\n";
echo XepLoai::tuDiem(81.75)->value, "\n";
var_dump(XepLoai::tryFrom('Xuất sắc'));
foreach (XepLoai::cases() as $loai) {
    echo $loai->name, ' = ', $loai->value, "\n";
}
$ngay = new DateTimeImmutable('2026-12-01');
$trangThai = TrangThaiLop::tuNgay(
    new DateTimeImmutable('2026-11-01'),
    new DateTimeImmutable('2026-12-31'),
    $ngay,
);
echo $trangThai->value, ' - còn nhận đăng ký: ', var_export($trangThai->conNhanDangKy(), true), "\n";