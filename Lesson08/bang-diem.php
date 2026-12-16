<?php

declare(strict_types=1);

use App\Model\DuLieuMau;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Bảng điểm lớp PLFD-K07';
$trangHienTai = 'bang-diem.php';
require_once __DIR__ . '/includes/header.php';

$lop = DuLieuMau::lopHoc('PLFD-K07');
$danhSach = $lop->danhSach();
$caoNhat = $lop->xepHangDau(1)[0] ?? null;
$thongKeLoai = $lop->thongKeXepLoai();
?>
        <section class="card">
            <h2>Kết quả học tập</h2>
            <table class="bang">
                <tr><th>Mã HV</th><th>Họ tên</th><th>Thực hành</th><th>Quá trình</th><th>Tổng kết</th><th>Xếp loại</th></tr>
                <?php foreach ($danhSach as $hv): ?>
                    <?php $xl = $hv->xepLoai(); ?>
                    <tr>
                        <td><?= $hv->maHocVien() ?></td>
                        <td><?= h($hv->hoTen) ?></td>
                        <td class="so"><?= dinhDangSo($hv->thucHanh(), 1) ?></td>
                        <td class="so"><?= dinhDangSo($hv->quaTrinh(), 1) ?></td>
                        <td class="so"><?= dinhDangSo($hv->tongKet()) ?></td>
                        <td><span class="nhan <?= $xl->lopCss() ?>"><?= $xl->value ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
        <section class="card">
            <h2>Thống kê</h2>
            <table class="info">
                <tr><th>Số học viên đạt</th><td><?= $lop->soDat() ?> / <?= $lop->siSo() ?> (<?= dinhDangSo($lop->tyLeDat(), 1) ?>%)</td></tr>
                <tr><th>Điểm trung bình lớp</th><td><?= dinhDangSo($lop->diemTrungBinh()) ?></td></tr>
                <tr><th>Điểm cao nhất</th><td><?= dinhDangSo($lop->diemCaoNhat()) ?><?= $caoNhat !== null ? ' (' . h($caoNhat->hoTen) . ')' : '' ?></td></tr>
                <tr>
                    <th>Phân bổ xếp loại</th>
                    <td>
                        <?php
                        $chiTiet = [];
                        foreach ($thongKeLoai as $tenLoai => $soLuong) {
                            $chiTiet[] = h($tenLoai) . ' ' . $soLuong;
                        }
                        echo implode(', ', $chiTiet);
                        ?>
                    </td>
                </tr>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>