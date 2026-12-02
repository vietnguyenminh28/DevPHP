<?php

declare(strict_types=1);

$tieuDe = 'Danh sách học viên';
$trangHienTai = 'hoc-vien-ds.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';
require_once __DIR__ . '/includes/kho-json.php';

$tuKhoa = trim((string) ($_GET['q'] ?? ''));
$lopLoc = (string) ($_GET['lop'] ?? '');
$sapXep = ($_GET['sx'] ?? 'diem') === 'ten' ? 'ten' : 'diem';
$dsLop = array_values(array_unique(array_column(layDanhSachHocVien(), 'lop')));

$ds = array_map(function (array $hv): array {
    $hv['tongKet'] = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']);
    return $hv;
}, layTatCaHocVien());

$tuKhoaChuan = strtolower(boDauTiengViet($tuKhoa));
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
                    <tr>
                        <td><?= taoMaHocVien($hv['id']) ?></td>
                        <td>
                            <?php if (!empty($hv['anh'])): ?>
                                <img src="uploads/<?= h((string) $hv['anh']) ?>" alt="<?= h($hv['hoTen']) ?>" class="anh-dai-dien">
                            <?php endif; ?>
                        </td>
                        <td><?= h(chuanHoaHoTen($hv['hoTen'])) ?></td>
                        <td><?= h(vietTatHoTen($hv['hoTen'])) ?></td>
                        <td><?= h(cheEmail($hv['email'])) ?></td>
                        <td><?= h($hv['lop']) ?></td>
                        <td class="so"><?= dinhDangSo($hv['tongKet']) ?></td>
                        <td><span class="nhan <?= $hv['tongKet'] >= DIEM_DAT ? 'nhan-dat' : 'nhan-chua-dat' ?>"><?= xepLoai($hv['tongKet']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($ds === []): ?>
                    <tr><td colspan="8">Không có học viên phù hợp.</td></tr>
                <?php endif; ?>
            </table>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>