<?php

declare(strict_types=1);

use App\Contract\TinhPhi;
use App\Model\DuLieuMau;
use App\Model\KhoaHoc;
use App\Policy\PhiDangKySom;
use App\Policy\PhiHocVienCu;
use App\Policy\PhiNhom;
use App\Policy\PhiNiemYet;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Học phí theo chính sách';
$trangHienTai = 'hoc-phi.php';
require_once __DIR__ . '/includes/header.php';

// Thêm chính sách mới: chỉ cần thêm một đối tượng vào mảng, không sửa mã bên dưới (mở rộng mà không sửa)
/** @var list<TinhPhi> $chinhSach */
$chinhSach = [new PhiNiemYet(), new PhiDangKySom(), new PhiHocVienCu(), new PhiNhom(4), new PhiNhom(2)];
$dsKhoaHoc = DuLieuMau::khoaHoc();
?>

        <section class="card">
            <h2>Bảng học phí theo chính sách (đã gồm <?= dinhDangTien(KhoaHoc::PHI_TAI_LIEU) ?> phí tài liệu)</h2>
            <table class="bang">
                <tr>
                    <th>Mã</th>
                    <th>Tên khóa học</th>
                    <?php foreach ($chinhSach as $cs): ?>
                        <th><?= h($cs->ten()) ?></th>
                    <?php endforeach; ?>
                </tr>
                <?php foreach ($dsKhoaHoc as $kh): ?>
                    <tr>
                        <td><?= h($kh->ma) ?></td>
                        <td><?= h($kh->ten) ?></td>
                        <?php foreach ($chinhSach as $cs): ?>
                            <td class="so"><?= dinhDangTien($kh->tongPhaiDongTheo($cs)) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
