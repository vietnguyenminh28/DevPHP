<?php

declare(strict_types=1);

use App\Model\DuLieuMau;
use App\Model\HocVien;

require_once __DIR__ . '/src/bootstrap.php';

$tieuDe = 'Danh sách học viên';
$trangHienTai = 'hoc-vien-ds.php';
require_once __DIR__ . '/includes/header.php';

$tuKhoa = trim((string) ($_GET['q'] ?? ''));
$lopLoc = (string) ($_GET['lop'] ?? '');
$sapXep = ($_GET['sx'] ?? 'diem') === 'ten' ? 'ten' : 'diem';
$dsLop = DuLieuMau::dsMaLop();

$ds = DuLieuMau::hocVien();

$tuKhoaChuan = strtolower(boDauTiengViet($tuKhoa));
$ds = array_filter($ds, function (HocVien $hv) use ($lopLoc, $tuKhoaChuan): bool {
    if ($lopLoc !== '' && $hv->lop !== $lopLoc) {
        return false;
    }
    return $tuKhoaChuan === '' || str_contains(strtolower(boDauTiengViet($hv->hoTen)), $tuKhoaChuan);
});

usort($ds, function (HocVien $a, HocVien $b) use ($sapXep): int {
    if ($sapXep === 'ten') {
        $tenA = taoSlug(substr(strrchr(' ' . $a->hoTen, ' '), 1));
        $tenB = taoSlug(substr(strrchr(' ' . $b->hoTen, ' '), 1));
        return [$tenA, taoSlug($a->hoTen)] <=> [$tenB, taoSlug($b->hoTen)];
    }
    return $b->tongKet() <=> $a->tongKet();
});
?>
        <section class="card">
            <h2>Tìm kiếm</h2>
            <form method="get" class="dang-ky">
                <label for="q">Từ khóa (họ tên, không phân biệt dấu)</label>
                <input type="text" id="q" name="q" value="<?= h($tuKhoa) ?>">
                <label for="lop">Lớp</label>
                <select id="lop" name="lop">
                    <option value="">Tất cả</option>
                    <?php foreach ($dsLop as $lop): ?>
                        <option value="<?= h($lop) ?>"<?= $lopLoc === $lop ? ' selected' : '' ?>><?= h($lop) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="sx">Sắp xếp</label>
                <select id="sx" name="sx">
                    <option value="diem"<?= $sapXep === 'diem' ? ' selected' : '' ?>>Điểm giảm dần</option>
                    <option value="ten"<?= $sapXep === 'ten' ? ' selected' : '' ?>>Tên A-Z</option>
                </select>
                <button type="submit" class="chinh">Tìm</button>
            </form>
        </section>
        <section class="card">
            <h2>Tìm thấy <?= count($ds) ?> học viên</h2>
            <p>Từ khóa: <strong><?= h($tuKhoa === '' ? '(không)' : $tuKhoa) ?></strong> · Lớp: <strong><?= h($lopLoc === '' ? 'tất cả' : $lopLoc) ?></strong> · Sắp xếp: <strong><?= $sapXep === 'ten' ? 'theo tên' : 'theo điểm giảm dần' ?></strong></p>
            <table class="bang">
                <tr><th>Mã HV</th><th>Ảnh</th><th>Họ tên</th><th>Viết tắt</th><th>Email</th><th>Lớp</th><th>Tổng kết</th><th>Xếp loại</th></tr>
                <?php foreach ($ds as $hv): ?>
                    <?php $xl = $hv->xepLoai(); ?>
                    <tr>
                        <td><?= $hv->maHocVien() ?></td>
                        <td>
                            <?php if (!empty($hv->anh)): ?>
                                <img src="uploads/<?= h((string) $hv->anh) ?>" alt="<?= h($hv->hoTen) ?>" class="anh-dai-dien">
                            <?php endif; ?>
                        </td>
                        <td><?= h(chuanHoaHoTen($hv->hoTen)) ?></td>
                        <td><?= h(vietTatHoTen($hv->hoTen)) ?></td>
                        <td><?= h(cheEmail($hv->email)) ?></td>
                        <td><?= h($hv->lop) ?></td>
                        <td class="so"><?= dinhDangSo($hv->tongKet()) ?></td>
                        <td><span class="nhan <?= $xl->lopCss() ?>"><?= $xl->value ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($ds === []): ?>
                    <tr><td colspan="8">Không có học viên phù hợp.</td></tr>
                <?php endif; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>