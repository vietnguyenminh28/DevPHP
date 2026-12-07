<?php

declare(strict_types=1);

const SO_DONG_MOI_TRANG = 5;

$tieuDe = 'Danh sách học viên';
$trangHienTai = 'hoc-vien-ds.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/du-lieu.php';

$tuKhoa = trim((string) ($_GET['q'] ?? ''));
$lopLoc = (string) ($_GET['lop'] ?? '');
$sapXep = in_array($_GET['sx'] ?? '', ['ten', 'moi'], true) ? (string) $_GET['sx'] : 'diem';
$dsLop = layDanhSachLop();
if (!in_array($lopLoc, $dsLop, true)) {
    $lopLoc = '';
}

$tong = demHocVien($tuKhoa, $lopLoc);
$soTrang = max(1, (int) ceil($tong / SO_DONG_MOI_TRANG));
$trang = min($soTrang, max(1, (int) filter_var($_GET['trang'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['default' => 1]])));

$ds = array_map(function (array $hv): array {
    $hv['tongKet'] = tinhTongKet($hv['thucHanh'], $hv['quaTrinh']);
    return $hv;
}, timHocVien($tuKhoa, $lopLoc, $sapXep, $trang, SO_DONG_MOI_TRANG));

function urlTrang(int $trang): string
{
    return 'hoc-vien-ds.php?' . http_build_query(array_merge($_GET, ['trang' => $trang]));
}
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
                    <option value="moi"<?= $sapXep === 'moi' ? ' selected' : '' ?>>Mới đăng ký</option>
                </select>
                <button type="submit" class="chinh">Tìm</button>
            </form>
        </section>
        <section class="card">
            <h2>Tìm thấy <?= $tong ?> học viên (trang <?= $trang ?>/<?= $soTrang ?>)</h2>
            <p>Từ khóa: <strong><?= h($tuKhoa === '' ? '(không)' : $tuKhoa) ?></strong> · Lớp: <strong><?= h($lopLoc === '' ? 'tất cả' : $lopLoc) ?></strong> · Sắp xếp: <strong><?= $sapXep === 'ten' ? 'theo tên' : ($sapXep === 'moi' ? 'mới đăng ký' : 'theo điểm giảm dần') ?></strong></p>
            <table class="bang">
                <tr><th>Mã HV</th><th>Ảnh</th><th>Họ tên</th><th>Viết tắt</th><th>Email</th><th>Lớp</th><th>Tổng kết</th><th>Xếp loại</th><th>Thao tác</th></tr>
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
                        <td>
                            <a href="hoc-vien-sua.php?id=<?= $hv['id'] ?>" class="nut-phu">Sửa</a>
                            <form class="inline" method="post" action="hoc-vien-xoa.php" onsubmit="return confirm('Xóa học viên <?= h($hv['hoTen']) ?>?');">
                                <?= truongCsrf() ?>
                                <input type="hidden" name="id" value="<?= $hv['id'] ?>">
                                <button type="submit" class="nut-phu">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($ds === []): ?>
                    <tr><td colspan="9">Không có học viên phù hợp.</td></tr>
                <?php endif; ?>
            </table>
            <?php if ($soTrang > 1): ?>
                <nav class="phan-trang">
                    <?php for ($i = 1; $i <= $soTrang; $i++): ?>
                        <a href="<?= h(urlTrang($i)) ?>"<?= $i === $trang ? ' class="active"' : '' ?>><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
