<?php

declare(strict_types=1);

$tieuDe = 'Danh sách học viên';
$trangHienTai = 'hoc-vien-ds.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';

$tuKhoa = '';
$lopLoc = '';
$sapXep = 'diem';

$ds = array_map(function (array $hv): array {
    $hv['tongKet'] = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']);
    return $hv;
}, layDanhSachHocVien());

$tuKhoaChuan = strtolower(boDauTiengViet(trim($tuKhoa)));
$ds = array_filter($ds, function (array $hv) use ($lopLoc, $tuKhoaChuan): bool {
    if ($lopLoc !== '' && $hv['lop'] !== $lopLoc) {
        return false;
    }
    return $tuKhoaChuan === '' || str_contains(strtolower(boDauTiengViet($hv['hoTen'])), $tuKhoaChuan);
});

usort($ds, function (array $a, array $b) use ($sapXep): int {
    if ($sapXep === 'ten') {
        $tenA = taoSlug(substr(strrchr(' ' . $a['hoTen'], ' '), 1));
        $tenB = taoSlug(substr(strrchr(' ' . $b['hoTen'], ' '), 1));
        return [$tenA, taoSlug($a['hoTen'])] <=> [$tenB, taoSlug($b['hoTen'])];
    }
    return $b['tongKet'] <=> $a['tongKet'];
});
?>

<section class="card">
            <h2>Tìm thấy <?= count($ds) ?> học viên</h2>
            <p>Từ khóa: <strong><?= h($tuKhoa === '' ? '(không)' : $tuKhoa) ?></strong> · Lớp: <strong><?= h($lopLoc === '' ? 'tất cả' : $lopLoc) ?></strong> · Sắp xếp: <strong><?= $sapXep === 'ten' ? 'theo tên' : 'theo điểm giảm dần' ?></strong></p>
            <table class="bang">
                <tr><th>Mã HV</th><th>Họ tên</th><th>Viết tắt</th><th>Email</th><th>Lớp</th><th>Tổng kết</th><th>Xếp loại</th></tr>
                <?php foreach ($ds as $hv): ?>
                    <tr>
                        <td><?= taoMaHocVien($hv['id']) ?></td>
                        <td><?= h(chuanHoaHoTen($hv['hoTen'])) ?></td>
                        <td><?= h(vietTatHoTen($hv['hoTen'])) ?></td>
                        <td><?= h(cheEmail($hv['email'])) ?></td>
                        <td><?= h($hv['lop']) ?></td>
                        <td class="so"><?= dinhDangSo($hv['tongKet']) ?></td>
                        <td><span class="nhan <?= $hv['tongKet'] >= DIEM_DAT ? 'nhan-dat' : 'nhan-chua-dat' ?>"><?= xepLoai($hv['tongKet']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($ds === []): ?>
                    <tr><td colspan="7">Không có học viên phù hợp.</td></tr>
                <?php endif; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>