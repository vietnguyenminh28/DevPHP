<?php

declare(strict_types=1);

$tieuDe = 'Bảng điểm lớp PLFD-K07';
$trangHienTai = 'bang-diem.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';

$danhSach = array_values(array_filter(layDanhSachHocVien(), fn(array $hv): bool => $hv['lop'] === 'PLFD-K07'));

$soDat = 0;
$tongDiemCaLop = 0.0;
$diemCaoNhat = -1.0;
$tenCaoNhat = '';
$soHocVien = 0;
foreach ($danhSach as $hv) {
    $tongKet = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']);
    $soHocVien++;
    $tongDiemCaLop += $tongKet;
    if ($tongKet >= DIEM_DAT) {
        $soDat++;
    }
    if ($tongKet > $diemCaoNhat) {
        $diemCaoNhat = $tongKet;
        $tenCaoNhat = $hv['hoTen'];
    }
}
$diemTrungBinh = $tongDiemCaLop / $soHocVien;
?>
        <section class="card">
            <h2>Kết quả học tập</h2>
            <table class="bang">
                <tr><th>Mã HV</th><th>Họ tên</th><th>Thực hành</th><th>Quá trình</th><th>Tổng kết</th><th>Xếp loại</th></tr>
                <?php foreach ($danhSach as $hv): ?>
                    <?php $tongKet = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']); ?>
                    <tr>
                        <td><?= taoMaHocVien($hv['id']) ?></td>
                        <td><?= h($hv['hoTen']) ?></td>
                        <td class="so"><?= dinhDangSo($hv['thucHanh'], 1) ?></td>
                        <td class="so"><?= dinhDangSo($hv['quaTrinh'], 1) ?></td>
                        <td class="so"><?= dinhDangSo($tongKet) ?></td>
                        <td><span class="nhan <?= $tongKet >= DIEM_DAT ? 'nhan-dat' : 'nhan-chua-dat' ?>"><?= xepLoai($tongKet) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
        <section class="card">
            <h2>Thống kê</h2>
            <table class="info">
                <tr><th>Số học viên đạt</th><td><?= $soDat ?> / <?= $soHocVien ?></td></tr>
                <tr><th>Điểm trung bình lớp</th><td><?= dinhDangSo($diemTrungBinh) ?></td></tr>
                <tr><th>Điểm cao nhất</th><td><?= dinhDangSo($diemCaoNhat) ?> (<?= h($tenCaoNhat) ?>)</td></tr>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>