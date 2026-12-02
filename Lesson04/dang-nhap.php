<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/kho-json.php';
require_once __DIR__ . '/includes/bao-mat.php';

batDauPhien();
$tenDangNhap = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenDangNhap = trim((string) ($_POST['tenDangNhap'] ?? ''));
    if (!kiemTraCsrf($_POST['csrf'] ?? null)) {
        http_response_code(419);
        datFlash('loi', 'Phiên làm việc không hợp lệ, vui lòng thử lại.');
    } else {
        $nd = xacThucTaiKhoan($tenDangNhap, (string) ($_POST['matKhau'] ?? ''));
        if ($nd !== null) {
            dangNhap($nd);
            datFlash('ok', 'Đăng nhập thành công.');
            header('Location: hoc-vien-ds.php');
            exit;
        }
        datFlash('loi', 'Tên đăng nhập hoặc mật khẩu không đúng.');
    }
}

$tieuDe = 'Đăng nhập';
$trangHienTai = 'dang-nhap.php';
require_once __DIR__ . '/includes/header.php';
?>
        <section class="card">
            <h2>Đăng nhập hệ thống</h2>
            <form method="post" class="dang-ky">
                <?= truongCsrf() ?>
                <label for="tenDangNhap">Tên đăng nhập</label>
                <input type="text" id="tenDangNhap" name="tenDangNhap" value="<?= h($tenDangNhap) ?>" required>

                <label for="matKhau">Mật khẩu</label>
                <input type="password" id="matKhau" name="matKhau" required>

                <button type="submit" class="chinh">Đăng nhập</button>
            </form>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>