<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/du-lieu.php';
require_once __DIR__ . '/includes/kiem-tra.php';
require_once __DIR__ . '/includes/kho-db.php';
require_once __DIR__ . '/includes/bao-mat.php';

batDauPhien();
yeuCauDangNhap();

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
$hv = $id === false ? null : layHocVienTheoId($id);
if ($hv === null) {
    http_response_code(404);
    exit('Không tìm thấy học viên.');
}

$dsLop = layDanhSachLop();
$loi = [];
$cu = [
    'hoTen'   => $hv['hoTen'],
    'email'   => (string) $hv['email'],
    'sdt'     => (string) $hv['sdt'],
    'namSinh' => (string) $hv['namSinh'],
    'lop'     => $hv['lop'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!kiemTraCsrf($_POST['csrf'] ?? null)) {
        http_response_code(419);
        exit('Token CSRF không hợp lệ.');
    }

    $kq = kiemTraDangKy($_POST, $dsLop);
    $loi = $kq['loi'];
    $cu = array_merge($cu, [
        'hoTen'   => (string) ($_POST['hoTen'] ?? ''),
        'email'   => (string) ($_POST['email'] ?? ''),
        'sdt'     => (string) ($_POST['sdt'] ?? ''),
        'namSinh' => (string) ($_POST['namSinh'] ?? ''),
        'lop'     => (string) ($_POST['lop'] ?? ''),
    ]);

    if ($loi === []) {
        try {
            suaHocVien($id, $kq['dl']);
            datFlash('ok', 'Đã cập nhật học viên ' . $kq['dl']['hoTen'] . '.');
            header('Location: hoc-vien-ds.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $loi['email'] = 'Email này đã thuộc về học viên khác.';
        }
    }
    http_response_code(422);
}

$tieuDe = 'Sửa thông tin học viên';
$trangHienTai = 'hoc-vien-ds.php';
require_once __DIR__ . '/includes/header.php';
?>
        <section class="card">
            <h2>Sửa thông tin học viên</h2>
            <form method="post" class="dang-ky" novalidate>
                <?= truongCsrf() ?>
                <input type="hidden" name="id" value="<?= h((string) $id) ?>">

                <label for="hoTen">Họ và tên</label>
                <input type="text" id="hoTen" name="hoTen" value="<?= h($cu['hoTen']) ?>">
                <?php if (isset($loi['hoTen'])): ?><p class="loi-truong"><?= h($loi['hoTen']) ?></p><?php endif; ?>

                <label for="email">Email (không bắt buộc)</label>
                <input type="email" id="email" name="email" value="<?= h($cu['email']) ?>">
                <?php if (isset($loi['email'])): ?><p class="loi-truong"><?= h($loi['email']) ?></p><?php endif; ?>

                <label for="sdt">Số điện thoại</label>
                <input type="text" id="sdt" name="sdt" value="<?= h($cu['sdt']) ?>">
                <?php if (isset($loi['sdt'])): ?><p class="loi-truong"><?= h($loi['sdt']) ?></p><?php endif; ?>

                <label for="namSinh">Năm sinh</label>
                <input type="number" id="namSinh" name="namSinh" value="<?= h($cu['namSinh']) ?>">
                <?php if (isset($loi['namSinh'])): ?><p class="loi-truong"><?= h($loi['namSinh']) ?></p><?php endif; ?>

                <label for="lop">Lớp</label>
                <select id="lop" name="lop">
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach ($dsLop as $lop): ?>
                        <option value="<?= h($lop) ?>"<?= $cu['lop'] === $lop ? ' selected' : '' ?>><?= h($lop) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($loi['lop'])): ?><p class="loi-truong"><?= h($loi['lop']) ?></p><?php endif; ?>

                <button type="submit" class="chinh">Lưu thay đổi</button>
            </form>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>