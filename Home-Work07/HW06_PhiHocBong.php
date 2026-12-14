<?php

declare(strict_types=1);

require_once __DIR__ . '/../Lesson07/src/bootstrap.php';

$dsKhoaHoc = DuLieuMau::khoaHoc();
$plfd = null;
foreach ($dsKhoaHoc as $kh) {
    if ($kh->ma === 'PLFD') {
        $plfd = $kh;
        break;
    }
}
assert($plfd instanceof KhoaHoc, 'Không tìm thấy khóa học PLFD.');

$dsHocVien = new DanhSachHocVien(...DuLieuMau::hocVien());
$binh = $dsHocVien->tim(2); // Trần Thị Bình (Giỏi: 90 & 88 => 89)
$an = $dsHocVien->tim(1);   // Nguyễn Văn An (Khá: 78 & 85.5 => 81.75)
$huy = $dsHocVien->tim(6);  // Đặng Quốc Huy (Chưa đạt: 45 & 50 => 47.5)

assert($binh instanceof HocVien && $binh->xepLoai() === XepLoai::Gioi);
assert($an instanceof HocVien && $an->xepLoai() === XepLoai::Kha);
assert($huy instanceof HocVien && $huy->xepLoai() === XepLoai::ChuaDat);

$phiBinh = $plfd->tongPhaiDongTheo(new PhiHocBong($binh));
$phiAn = $plfd->tongPhaiDongTheo(new PhiHocBong($an));
$phiHuy = $plfd->tongPhaiDongTheo(new PhiHocBong($huy));

assert($phiBinh === 8_950_000, 'Học viên Giỏi của PLFD phải đóng 8.950.000 đ.');
assert($phiAn === 10_825_000, 'Học viên Khá của PLFD phải đóng 10.825.000 đ.');
assert($phiHuy === 12_700_000, 'Học viên Chưa đạt của PLFD phải đóng 12.700.000 đ.');

foreach ([$binh, $an, $huy] as $hv) {
    $chinhSach = new PhiHocBong($hv);
    $tong = $plfd->tongPhaiDongTheo($chinhSach);
    echo sprintf(
        "%s (%s) đóng %s đ\n",
        $hv->hoTen,
        $hv->xepLoai()->value,
        number_format($tong, 0, ',', '.'),
    );
}
