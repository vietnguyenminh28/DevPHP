<?php

declare(strict_types=1);

use App\Model\DuLieuMau;
use App\Model\KhoaHoc;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Danh sách khóa học';
$trangHienTai = 'khoa-hoc-ds.php';
require_once __DIR__ . '/includes/header.php';

$dsKhoaHoc = DuLieuMau::khoaHoc();
$tongHocPhi = array_sum(array_map(fn(KhoaHoc $kh): int => $kh->hocPhi, $dsKhoaHoc));
$tongSoGio = array_sum(array_map(fn(KhoaHoc $kh): int => $kh->soGio, $dsKhoaHoc));

$cao = $dsKhoaHoc[0];
foreach ($dsKhoaHoc as $kh) {
    if ($kh->donGiaMotGio() > $cao->donGiaMotGio()) {
        $cao = $kh;
    }
}
?>

        <section class="card">
            <h2><?= count($dsKhoaHoc) ?> khóa học đang mở</h2>
            <table class="bang">
                <tr><th>Mã</th><th>Tên khóa học</th><th>Số giờ</th><th>Học phí</th><th>Đơn giá/giờ</th><th>Giảm ĐK sớm</th><th>Số tiền phải đóng</th><th>Slug</th></tr>
                <?php foreach ($dsKhoaHoc as $kh): ?>
                    <tr>
                        <td><a href="khoa-hoc-chi-tiet.php?ma=<?= urlencode($kh->ma) ?>"><?= h($kh->ma) ?></a></td>
                        <td><?= h($kh->ten) ?></td>
                        <td class="so"><?= $kh->soGio ?></td>
                        <td class="so"><?= dinhDangTien($kh->hocPhi) ?></td>
                        <td class="so"><?= dinhDangSo($kh->donGiaMotGio()) ?> đ/giờ</td>
                        <td class="so"><?= dinhDangTien($kh->tienGiam(true)) ?></td>
                        <td class="so"><strong><?= dinhDangTien($kh->tongPhaiDong(true)) ?></strong></td>
                        <td><?= h(taoSlug($kh->ten)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
        <section class="card">
            <h2>Tổng hợp</h2>
            <table class="info">
                <tr><th>Tổng số giờ</th><td><?= $tongSoGio ?> giờ</td></tr>
                <tr><th>Tổng học phí</th><td><?= dinhDangTien($tongHocPhi) ?></td></tr>
                <tr><th>Đơn giá/giờ cao nhất</th><td>[<?= h($cao->ma) ?>] <?= dinhDangSo($cao->donGiaMotGio()) ?> đ/giờ</td></tr>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>