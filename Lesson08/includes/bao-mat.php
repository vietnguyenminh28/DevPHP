<?php

declare(strict_types=1);

function batDauPhien(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function datFlash(string $loai, string $noiDung): void
{
    batDauPhien();
    $_SESSION['flash'][] = ['loai' => $loai, 'noiDung' => $noiDung];
}

function layFlash(): array
{
    batDauPhien();
    $ds = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $ds;
}

function taoCsrf(): string
{
    batDauPhien();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function truongCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . h(taoCsrf()) . '">';
}

function kiemTraCsrf(?string $token): bool
{
    batDauPhien();
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function xacThucTaiKhoan(string $tenDangNhap, string $matKhau): ?array
{
    foreach (docJson('tai-khoan.json') as $tk) {
        if ($tk['tenDangNhap'] === $tenDangNhap) {
            if (password_verify($matKhau, $tk['matKhauHash'])) {
                return [
                    'tenDangNhap' => $tk['tenDangNhap'],
                    'hoTen' => $tk['hoTen'],
                    'vaiTro' => $tk['vaiTro'],
                ];
            }
            return null;
        }
    }
    password_verify($matKhau, '$2y$12$invalidinvalidinvalidinvalidinvalidinvalidinvalidinvalid.');
    return null;
}

function dangNhap(array $nguoiDung): void
{
    batDauPhien();
    session_regenerate_id(true);
    $_SESSION['nguoiDung'] = $nguoiDung;
}

function dangXuat(): void
{
    batDauPhien();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $p['path'],
            'httponly' => true,
        ]);
    }
    session_destroy();
}

function nguoiDungHienTai(): ?array
{
    batDauPhien();
    return $_SESSION['nguoiDung'] ?? null;
}

function yeuCauDangNhap(): array
{
    $nd = nguoiDungHienTai();
    if ($nd === null) {
        datFlash('loi', 'Vui lòng đăng nhập để tiếp tục.');
        header('Location: dang-nhap.php');
        exit;
    }
    return $nd;
}