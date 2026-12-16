<?php

declare(strict_types=1);

use App\Model\DuLieuMau;
use App\Model\GiangVien;
use App\Model\HocVien;
use App\Model\NguoiDung;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Danh bạ trung tâm';
$trangHienTai = 'danh-ba.php';
require_once __DIR__ . '/includes/header.php';

$vaiTroLoc = (string) ($_GET['vaitro'] ?? '');
$ds = DuLieuMau::nguoiDung();
if ($vaiTroLoc === 'hocvien') {
    $ds = array_filter($ds, fn(NguoiDung $nd): bool => $nd instanceof HocVien);   // instanceof: kiểm tra loại thực sự
} elseif ($vaiTroLoc === 'giangvien') {
    $ds = array_filter($ds, fn(NguoiDung $nd): bool => $nd instanceof GiangVien);
}
?>

        <section class="card">
            <h2>Lọc theo vai trò</h2>
            <form method="get" class="dang-ky">
                <label for="vaitro">Vai trò</label>
                <select id="vaitro" name="vaitro">
                    <option value="">Tất cả</option>
                    <option value="giangvien"<?= $vaiTroLoc === 'giangvien' ? ' selected' : '' ?>>Giảng viên</option>
                    <option value="hocvien"<?= $vaiTroLoc === 'hocvien' ? ' selected' : '' ?>>Học viên</option>
                </select>
                <button type="submit" class="chinh">Lọc</button>
            </form>
        </section>
        <section class="card">
            <h2>Danh bạ (<?= count($ds) ?> người)</h2>
            <table class="bang">
                <tr>
                    <th>Mã</th>
                    <th>Họ tên</th>
                    <th>Vai trò</th>
                    <th>Tuổi</th>
                    <th>Thông tin thêm</th>
                </tr>
                <?php foreach ($ds as $nd): ?>
                    <tr>
                        <td><?= h($nd->maDinhDanh()) ?></td>
                        <td><?= h($nd->hoTen) ?></td>
                        <td><?= h($nd->vaiTro()) ?></td>
                        <td class="so"><?= $nd->tuoi() ?></td>
                        <td>
                            <?php if ($nd instanceof GiangVien): ?>
                                Chuyên môn: <?= h($nd->chuyenMon) ?> · <?= $nd->soGioDay() ?> giờ · Thù lao: <?= dinhDangTien($nd->thuLao()) ?>
                            <?php elseif ($nd instanceof HocVien): ?>
                                Lớp: <?= h($nd->lop) ?> · Tổng kết: <?= dinhDangSo($nd->tongKet()) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
