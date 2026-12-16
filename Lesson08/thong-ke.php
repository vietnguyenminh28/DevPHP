<?php

declare(strict_types=1);

use App\Model\DuLieuMau;
use App\Model\HocVien;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Thống kê học viên theo lớp';
$trangHienTai = 'thong-ke.php';
require_once __DIR__ . '/includes/header.php';

$dsHocVien = DuLieuMau::hocVien();
$dsLop = array_map(DuLieuMau::lopHoc(...), DuLieuMau::dsMaLop());

$top = $dsHocVien;
usort($top, fn(HocVien $a, HocVien $b): int => $b->tongKet() <=> $a->tongKet());
$top = array_slice($top, 0, 3);

$tongHocVien = count($dsHocVien);
$trungBinhChung = $tongHocVien === 0 ? 0.0 : array_reduce($dsHocVien, fn(float $cong, HocVien $hv): float => $cong + $hv->tongKet(), 0.0) / $tongHocVien;
$khongEmail = count(array_filter($dsHocVien, fn(HocVien $hv): bool => $hv->email === null));
?>
        <section class="card">
            <h2>Toàn trung tâm</h2>
            <table class="info">
                <tr><th>Tổng số học viên</th><td><?= $tongHocVien ?> (<?= count($dsLop) ?> lớp)</td></tr>
                <tr><th>Điểm trung bình chung</th><td><?= dinhDangSo($trungBinhChung) ?></td></tr>
                <tr><th>Học viên chưa có email</th><td><?= $khongEmail ?></td></tr>
            </table>
        </section>
        <section class="card">
            <h2>Theo lớp</h2>
            <table class="bang">
                <tr><th>Lớp</th><th>Sĩ số</th><th>Điểm TB</th><th>Cao nhất</th><th>Đạt</th><th>Tỷ lệ đạt</th></tr>
                <?php foreach ($dsLop as $lop): ?>
                    <tr>
                        <td><?= h($lop->ma) ?></td>
                        <td class="so"><?= $lop->siSo() ?></td>
                        <td class="so"><?= dinhDangSo($lop->diemTrungBinh()) ?></td>
                        <td class="so"><?= dinhDangSo($lop->diemCaoNhat()) ?></td>
                        <td class="so"><?= $lop->soDat() ?></td>
                        <td class="so"><?= dinhDangSo($lop->tyLeDat(), 1) ?>%</td>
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
                        <td><?= h($hv->hoTen) ?></td>
                        <td><?= h($hv->lop) ?></td>
                        <td class="so"><?= dinhDangSo($hv->tongKet()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>