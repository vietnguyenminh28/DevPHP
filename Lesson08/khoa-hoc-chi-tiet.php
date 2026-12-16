<?php

declare(strict_types=1);

use App\Model\DuLieuMau;
use App\Model\KhoaHoc;

require_once __DIR__ . '/src/bootstrap.php';

$ma = (string) ($_GET['ma'] ?? '');
$kh = DuLieuMau::khoaHocTheoMa($ma); // không cần if: ngoại lệ tự thoát khỏi trang

$tieuDe = 'Chi tiết khóa học ' . $kh->ma;
$trangHienTai = 'khoa-hoc-ds.php';
require_once __DIR__ . '/includes/header.php';
?>
        <section class="card">
            <h2><?= h($kh->ten) ?></h2>
            <table class="info">
                <tr><th>Mã khóa học</th><td><?= h($kh->ma) ?></td></tr>
                <tr><th>Tên khóa học</th><td><?= h($kh->ten) ?></td></tr>
                <tr><th>Số giờ</th><td><?= $kh->soGio ?> giờ</td></tr>
                <tr><th>Học phí</th><td><?= dinhDangTien($kh->hocPhi) ?></td></tr>
                <tr><th>Đơn giá/giờ</th><td><?= dinhDangSo($kh->donGiaMotGio()) ?> đ/giờ</td></tr>
                <tr><th>Phí tài liệu</th><td><?= dinhDangTien(KhoaHoc::PHI_TAI_LIEU) ?></td></tr>
                <tr><th>Giảm đăng ký sớm (10%)</th><td><?= dinhDangTien($kh->tienGiam(true)) ?></td></tr>
                <tr><th>Tổng phải đóng (đăng ký sớm)</th><td><strong><?= dinhDangTien($kh->tongPhaiDong(true)) ?></strong></td></tr>
            </table>
            <p style="margin-top: 16px;">
                <a href="khoa-hoc-ds.php" class="nut-phu">Quay lại danh sách khóa học</a>
            </p>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
