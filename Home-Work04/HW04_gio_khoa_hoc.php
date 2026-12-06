<?php

declare(strict_types=1);

const DANH_SACH_KHOA_HOC = [
    'PLFD' => ['ten' => 'PHP Laravel Web FullStack Developer', 'hocPhi' => 12_500_000],
    'FEND' => ['ten' => 'Thiết kế giao diện web (FrontEnd)', 'hocPhi' => 4_500_000],
    'PHPOOP' => ['ten' => 'Lập trình PHP và OOP', 'hocPhi' => 3_200_000],
    'MYSQL' => ['ten' => 'Cơ sở dữ liệu MySQL', 'hocPhi' => 2_000_000],
];

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function h(string $giaTri): string
{
    return htmlspecialchars($giaTri, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function taoCsrf(): string
{
    if (empty($_SESSION['csrf_gio'])) {
        $_SESSION['csrf_gio'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_gio'];
}

function kiemTraCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_gio'])
        && hash_equals($_SESSION['csrf_gio'], $token);
}

function dinhDangTien(int $soTien): string
{
    return number_format($soTien, 0, ',', '.') . ' đ';
}

if (!isset($_SESSION['gio_khoa_hoc']) || !is_array($_SESSION['gio_khoa_hoc'])) {
    $_SESSION['gio_khoa_hoc'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!kiemTraCsrf(is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : null)) {
        http_response_code(419);
        exit('Token CSRF không hợp lệ.');
    }

    $hanhDong = (string) ($_POST['hanhDong'] ?? '');
    $ma = (string) ($_POST['ma'] ?? '');

    if ($hanhDong === 'them' && isset(DANH_SACH_KHOA_HOC[$ma])) {
        if (!in_array($ma, $_SESSION['gio_khoa_hoc'], true)) {
            $_SESSION['gio_khoa_hoc'][] = $ma;
        }
    } elseif ($hanhDong === 'bo' && isset(DANH_SACH_KHOA_HOC[$ma])) {
        $_SESSION['gio_khoa_hoc'] = array_values(
            array_filter($_SESSION['gio_khoa_hoc'], fn(string $item): bool => $item !== $ma)
        );
    } elseif ($hanhDong === 'lamTrong') {
        $_SESSION['gio_khoa_hoc'] = [];
    }

    header('Location: HW04_gio_khoa_hoc.php');
    exit;
}

$gioHienTai = array_values(
    array_filter($_SESSION['gio_khoa_hoc'], fn(string $ma): bool => isset(DANH_SACH_KHOA_HOC[$ma]))
);
$tongHocPhi = 0;
foreach ($gioHienTai as $ma) {
    $tongHocPhi += DANH_SACH_KHOA_HOC[$ma]['hocPhi'];
}
$tokenCsrf = taoCsrf();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW04 - Giỏ khóa học</title>
</head>
<body>
    <h1>Danh sách khóa học</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Mã</th>
            <th>Tên khóa học</th>
            <th>Học phí</th>
            <th>Thao tác</th>
        </tr>
        <?php foreach (DANH_SACH_KHOA_HOC as $ma => $kh): ?>
            <?php $daCoTrongGio = in_array($ma, $gioHienTai, true); ?>
            <tr>
                <td><?= h($ma) ?></td>
                <td><?= h($kh['ten']) ?></td>
                <td><?= dinhDangTien($kh['hocPhi']) ?></td>
                <td>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="csrf" value="<?= h($tokenCsrf) ?>">
                        <input type="hidden" name="ma" value="<?= h($ma) ?>">
                        <?php if ($daCoTrongGio): ?>
                            <input type="hidden" name="hanhDong" value="bo">
                            <button type="submit">Bỏ khỏi giỏ</button>
                        <?php else: ?>
                            <input type="hidden" name="hanhDong" value="them">
                            <button type="submit">Thêm vào giỏ</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Giỏ khóa học hiện tại</h2>
    <p>
        Số lượng: <strong><?= count($gioHienTai) ?> khóa</strong> —
        Tổng học phí: <strong><?= dinhDangTien($tongHocPhi) ?></strong>
    </p>

    <?php if ($gioHienTai !== []): ?>
        <ul>
            <?php foreach ($gioHienTai as $ma): ?>
                <li><?= h($ma) ?> — <?= h(DANH_SACH_KHOA_HOC[$ma]['ten']) ?> (<?= dinhDangTien(DANH_SACH_KHOA_HOC[$ma]['hocPhi']) ?>)</li>
            <?php endforeach; ?>
        </ul>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= h($tokenCsrf) ?>">
            <input type="hidden" name="hanhDong" value="lamTrong">
            <button type="submit">Làm trống giỏ</button>
        </form>
    <?php endif; ?>
</body>
</html>