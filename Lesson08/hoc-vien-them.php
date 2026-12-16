<?php

declare(strict_types=1);

use App\Service\ThongBaoDangKy;

require_once __DIR__ . '/src/bootstrap.php';
require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/kiem-tra.php';
require_once __DIR__ . '/includes/bao-mat.php';

batDauPhien();
yeuCauDangNhap();

$dsLop = array_values(array_unique(array_column(layDanhSachHocVien(), 'lop')));
$loi = [];
$cu = ['hoTen' => '', 'email' => '', 'sdt' => '', 'namSinh' => '', 'lop' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!kiemTraCsrf($_POST['csrf'] ?? null)) {
        http_response_code(419);
        exit('Token CSRF không hợp lệ.');
    }

    $kq = kiemTraDangKy($_POST, $dsLop);
    $loi = $kq['loi'];
    $cu = array_merge($cu, [
        'hoTen' => (string) ($_POST['hoTen'] ?? ''),
        'email' => (string) ($_POST['email'] ?? ''),
        'sdt' => (string) ($_POST['sdt'] ?? ''),
        'namSinh' => (string) ($_POST['namSinh'] ?? ''),
        'lop' => (string) ($_POST['lop'] ?? ''),
    ]);

    $anh = ['ten' => null, 'loi' => null];
    if ($loi === []) {
        $anh = xuLyAnhDaiDien($_FILES['anh'] ?? null, __DIR__ . '/uploads/');
        if ($anh['loi'] !== null) {
            $loi['anh'] = $anh['loi'];
        }
    }

    if ($loi === []) {
        $dsMoi = docJson('hoc-vien-moi.json');
        $idLonNhat = max([0, ...array_column(layTatCaHocVien(), 'id')]);
        $dsMoi[] = $kq['dl'] + [
            'id' => $idLonNhat + 1,
            'thucHanh' => 0.0,
            'quaTrinh' => 0.0,
            'anh' => $anh['ten'],
        ];
        ghiJson('hoc-vien-moi.json', $dsMoi);
        nhatKy()->thongTin('Đăng ký học viên {ten} vào lớp {lop}', [
            'ten' => $kq['dl']['hoTen'],
            'lop' => $kq['dl']['lop'],
        ]);
        // Gửi thư xác nhận: lỗi gửi thư KHÔNG làm hỏng việc đăng ký (đã lưu rồi), chỉ báo nhẹ cho người dùng
        $daGui = (new ThongBaoDangKy(guiThu(), nhatKy()))
            ->guiXacNhan($kq['dl']['hoTen'], (string) ($kq['dl']['email'] ?? ''), $kq['dl']['lop']);
        $ghiChu = $daGui ? ' Đã gửi thư xác nhận.' : '';
        // die($ghiChu);
        
        datFlash('ok', 'Đã đăng ký học viên ' . $kq['dl']['hoTen'] . '.' . $ghiChu);
        header('Location: hoc-vien-ds.php');
        exit;
    }
    http_response_code(422);
}

$tieuDe = 'Đăng ký học viên';
$trangHienTai = 'hoc-vien-them.php';
require_once __DIR__ . '/includes/header.php';
?>
        <section class="card">
            <h2>Đăng ký học viên mới</h2>
            <form method="post" enctype="multipart/form-data" class="dang-ky" novalidate>
                <?= truongCsrf() ?>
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

                <label for="anh">Ảnh đại diện (JPG, PNG, WebP tối đa 2 MB)</label>
                <input type="file" id="anh" name="anh" accept="image/jpeg,image/png,image/webp">
                <?php if (isset($loi['anh'])): ?><p class="loi-truong"><?= h($loi['anh']) ?></p><?php endif; ?>

                <button type="submit" class="chinh">Đăng ký</button>
            </form>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?> 