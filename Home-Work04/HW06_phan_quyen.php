<?php

declare(strict_types=1);

const VAI_TRO_HOP_LE = ['admin', 'giangvien', 'hocvien'];

const BANG_QUYEN = [
    'admin' => ['xem', 'them', 'xoa', 'quan_ly_tai_khoan'],
    'giangvien' => ['xem', 'them'],
    'hocvien' => ['xem'],
];

function dangKyTaiKhoan(array &$dsTaiKhoan, string $tenDangNhap, string $matKhau, string $vaiTro): array
{
    $tenDangNhap = trim($tenDangNhap);

    if ($tenDangNhap === '') {
        return ['ok' => false, 'thongBao' => 'Tên đăng nhập không được để trống'];
    }

    foreach ($dsTaiKhoan as $tk) {
        if ($tk['tenDangNhap'] === $tenDangNhap) {
            return ['ok' => false, 'thongBao' => 'Tên đăng nhập đã tồn tại'];
        }
    }

    if (strlen($matKhau) < 8 || preg_match('/[A-Z]/', $matKhau) !== 1 || preg_match('/[0-9]/', $matKhau) !== 1) {
        return ['ok' => false, 'thongBao' => 'Mật khẩu phải từ 8 ký tự, có ít nhất một chữ hoa và một chữ số'];
    }

    if (!in_array($vaiTro, VAI_TRO_HOP_LE, true)) {
        return ['ok' => false, 'thongBao' => 'Vai trò không hợp lệ'];
    }

    $dsTaiKhoan[] = [
        'tenDangNhap' => $tenDangNhap,
        'matKhauHash' => password_hash($matKhau, PASSWORD_DEFAULT),
        'vaiTro' => $vaiTro,
    ];

    return ['ok' => true, 'thongBao' => 'Đăng ký thành công'];
}

function dangNhapThu(array $dsTaiKhoan, string $tenDangNhap, string $matKhau): ?array
{
    foreach ($dsTaiKhoan as $tk) {
        if ($tk['tenDangNhap'] === $tenDangNhap) {
            if (password_verify($matKhau, $tk['matKhauHash'])) {
                return [
                    'tenDangNhap' => $tk['tenDangNhap'],
                    'vaiTro' => $tk['vaiTro'],
                ];
            }
            return null;
        }
    }
    return null;
}

function coQuyen(string $vaiTro, string $quyen): bool
{
    return in_array($quyen, BANG_QUYEN[$vaiTro] ?? [], true);
}

$dsTaiKhoan = [];

$thu1 = dangKyTaiKhoan($dsTaiKhoan, 'admin01', 'Admin@123', 'admin');
$thu2 = dangKyTaiKhoan($dsTaiKhoan, 'gv01', 'GiangVien1', 'giangvien');
$thu3 = dangKyTaiKhoan($dsTaiKhoan, 'hv01', 'HocVien2026', 'hocvien');
$thuTrung = dangKyTaiKhoan($dsTaiKhoan, 'gv01', 'MatKhauMoi9', 'giangvien');
$thuYeu = dangKyTaiKhoan($dsTaiKhoan, 'hv02', 'abc', 'hocvien');

echo "=== THỬ ĐĂNG KÝ ===\n";
echo "admin01 (đúng): {$thu1['thongBao']}\n";
echo "gv01 (đúng): {$thu2['thongBao']}\n";
echo "hv01 (đúng): {$thu3['thongBao']}\n";
echo "gv01 (trùng): {$thuTrung['thongBao']}\n";
echo "hv02 (mật khẩu yếu 'abc'): {$thuYeu['thongBao']}\n";

echo "\n=== THỬ ĐĂNG NHẬP ===\n";
$dnDung = dangNhapThu($dsTaiKhoan, 'gv01', 'GiangVien1');
$dnSai = dangNhapThu($dsTaiKhoan, 'gv01', 'SaiMatKhau');
echo 'gv01 (đúng mật khẩu): ' . ($dnDung !== null ? 'Thành công — Vai trò: ' . $dnDung['vaiTro'] : 'Thất bại') . "\n";
echo 'gv01 (sai mật khẩu): ' . ($dnSai !== null ? 'Thành công' : 'Thất bại') . "\n";

echo "\n=== KIỂM TRA QUYỀN ===\n";
foreach (VAI_TRO_HOP_LE as $vt) {
    $xem = coQuyen($vt, 'xem') ? 'Có' : 'Không';
    $them = coQuyen($vt, 'them') ? 'Có' : 'Không';
    $xoa = coQuyen($vt, 'xoa') ? 'Có' : 'Không';
    $qltk = coQuyen($vt, 'quan_ly_tai_khoan') ? 'Có' : 'Không';
    echo "{$vt} -> xem: {$xem} | thêm: {$them} | xóa: {$xoa} | quản lý TK: {$qltk}\n";
}