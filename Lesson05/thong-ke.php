<?php

declare(strict_types=1);

$tieuDe = 'Thống kê học viên theo lớp';
$trangHienTai = 'thong-ke.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';

$dsHocVien = array_map(function (array $hv): array {
    $hv['tongKet'] = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']);
    return $hv;
}, layDanhSachHocVien());


$theoLop = [];
foreach ($dsHocVien as $hv) {
    $theoLop[$hv['lop']][] = $hv;
}
ksort($theoLop);

$thongKe = [];
foreach ($theoLop as $lop => $dsLop) {
    $diem = array_column($dsLop, 'tongKet');
    $soDat = count(array_filter($diem, fn(float $d): bool => $d >= DIEM_DAT));
    $thongKe[$lop] = [
        'siSo' => count($dsLop),
        'trungBinh' => array_sum($diem) / count($diem),
        'soDat' => $soDat,
        'cao' => max($diem),
    ];
}

$top = $dsHocVien;
usort($top, fn(array $a, array $b): int => $b['tongKet'] <=> $a['tongKet']);
$top = array_slice($top, 0, 3);

$tongHocVien = count($dsHocVien);
$trungBinhChung = array_reduce($dsHocVien, fn(float $cong, array $hv): float => $cong + $hv['tongKet'], 0.0) / $tongHocVien;
$khongEmail = count(array_filter($dsHocVien, fn(array $hv): bool => $hv['email'] === null));
?>

<section class="card">
            <h2>Toàn trung tâm</h2>
            <table class="info">
                <tr><th>Tổng số học viên</th><td><?= $tongHocVien ?> (<?= count($theoLop) ?> lớp)</td></tr>
                <tr><th>Điểm trung bình chung</th><td><?= dinhDangSo($trungBinhChung) ?></td></tr>
                <tr><th>Học viên chưa có email</th><td><?= $khongEmail ?></td></tr>
            </table>
        </section>
        <section class="card">
            <h2>Theo lớp</h2>
            <table class="bang">
                <tr><th>Lớp</th><th>Sĩ số</th><th>Điểm TB</th><th>Cao nhất</th><th>Đạt</th><th>Tỷ lệ đạt</th></tr>
                <?php foreach ($thongKe as $lop => $tk): ?>
                    <tr>
                        <td><?= h($lop) ?></td>
                        <td class="so"><?= $tk['siSo'] ?></td>
                        <td class="so"><?= dinhDangSo($tk['trungBinh']) ?></td>
                        <td class="so"><?= dinhDangSo($tk['cao']) ?></td>
                        <td class="so"><?= $tk['soDat'] ?></td>
                        <td class="so"><?= dinhDangSo($tk['soDat'] / $tk['siSo'] * 100, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
        <section class="card">
            <h2>Top 3 điểm cao nhất</h2>
            <table class="bang">
                <tr><th>Hạng</th><th>Họ tên</th><th>Lớp</th><th>Tổng kết</th></tr>
                <?php foreach ($top as $i => $hv): ?>
                    <tr>
                        <td class="so"><?= $i + 1 ?></td>
                        <td><?= h($hv['hoTen']) ?></td>
                        <td><?= h($hv['lop']) ?></td>
                        <td class="so"><?= dinhDangSo($hv['tongKet']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>