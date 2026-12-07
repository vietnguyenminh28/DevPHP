<?php

declare(strict_types=1);

function ketNoiPdo(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=127.0.0.1;dbname=qltt;charset=utf8mb4', 'root', '123456', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException) {
            fwrite(STDERR, "Không thể kết nối cơ sở dữ liệu.\n");
            exit(1);
        }
    }
    return $pdo;
}

function layCostHienTai(PDO $pdo, string $tenDangNhap): int
{
    $stmt = $pdo->prepare('SELECT mat_khau_hash FROM tai_khoan WHERE ten_dang_nhap = :ten');
    $stmt->execute([':ten' => $tenDangNhap]);
    $hash = (string) $stmt->fetchColumn();
    $thongTin = password_get_info($hash);

    return (int) ($thongTin['options']['cost'] ?? 0);
}

function dangNhapVaNangCap(string $tenDangNhap, string $matKhau): bool
{
    $pdo = ketNoiPdo();
    $stmt = $pdo->prepare('SELECT ten_dang_nhap, mat_khau_hash FROM tai_khoan WHERE ten_dang_nhap = :ten');
    $stmt->execute([':ten' => $tenDangNhap]);
    $tk = $stmt->fetch();

    if ($tk === false || !password_verify($matKhau, $tk['mat_khau_hash'])) {
        return false;
    }

    if (password_needs_rehash($tk['mat_khau_hash'], PASSWORD_DEFAULT)) {
        $hashMoi = password_hash($matKhau, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE tai_khoan SET mat_khau_hash = :hash WHERE ten_dang_nhap = :ten')
            ->execute([':hash' => $hashMoi, ':ten' => $tenDangNhap]);
    }

    return true;
}

function doiMatKhau(string $tenDangNhap, string $matKhauCu, string $matKhauMoi): bool
{
    $pdo = ketNoiPdo();
    $stmt = $pdo->prepare('SELECT mat_khau_hash FROM tai_khoan WHERE ten_dang_nhap = :ten');
    $stmt->execute([':ten' => $tenDangNhap]);
    $tk = $stmt->fetch();

    if ($tk === false || !password_verify($matKhauCu, $tk['mat_khau_hash'])) {
        return false;
    }

    $hashMoi = password_hash($matKhauMoi, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE tai_khoan SET mat_khau_hash = :hash WHERE ten_dang_nhap = :ten')
        ->execute([':hash' => $hashMoi, ':ten' => $tenDangNhap]);

    return true;
}

$pdo = ketNoiPdo();
$userThu = 'thu_rehash';
$passCu = 'Cu@123456';
$passMoi = 'Moi@654321';

try {
    $hashYeu = password_hash($passCu, PASSWORD_BCRYPT, ['cost' => 4]);
    $pdo->prepare(
        'INSERT INTO tai_khoan (ten_dang_nhap, mat_khau_hash, ho_ten, vai_tro)
         VALUES (:ten, :hash, :ho_ten, :vai_tro)'
    )->execute([
        ':ten' => $userThu,
        ':hash' => $hashYeu,
        ':ho_ten' => 'Tài khoản thử',
        ':vai_tro' => 'hoc_vien',
    ]);

    echo 'Cost ban đầu: ' . layCostHienTai($pdo, $userThu) . "\n";
    echo 'Đăng nhập với mật khẩu đúng: ' . (dangNhapVaNangCap($userThu, $passCu) ? 'true' : 'false') . "\n";
    echo 'Cost sau khi đăng nhập: ' . layCostHienTai($pdo, $userThu) . "\n";

    echo 'Đổi mật khẩu (sai mật khẩu cũ): ' . (doiMatKhau($userThu, 'SaiPass123', $passMoi) ? 'true' : 'false') . "\n";
    echo 'Đổi mật khẩu (đúng mật khẩu cũ): ' . (doiMatKhau($userThu, $passCu, $passMoi) ? 'true' : 'false') . "\n";

    echo 'Đăng nhập lại bằng mật khẩu cũ: ' . (dangNhapVaNangCap($userThu, $passCu) ? 'true' : 'false') . "\n";
    echo 'Đăng nhập lại bằng mật khẩu mới: ' . (dangNhapVaNangCap($userThu, $passMoi) ? 'true' : 'false') . "\n";
} finally {
    $pdo->prepare('DELETE FROM tai_khoan WHERE ten_dang_nhap = :ten')->execute([':ten' => $userThu]);
}