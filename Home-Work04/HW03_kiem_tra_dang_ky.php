<?php

declare(strict_types=1);

const KHOA_HOC_HOP_LE = ['PLFD', 'FEND', 'PHPOOP', 'MYSQL'];

function kiemTraDangKyKhoa(array $post): array
{
    $loi = [];

    $hoTen = trim((string) ($post['hoTen'] ?? ''));
    $email = trim((string) ($post['email'] ?? ''));
    $khoaHoc = (string) ($post['khoaHoc'] ?? '');
    $soThangRaw = $post['soThang'] ?? '';
    $soThang = (is_int($soThangRaw) || is_string($soThangRaw))
        ? filter_var($soThangRaw, FILTER_VALIDATE_INT)
        : false;
    $dongY = $post['dongY'] ?? null;

    if (mb_strlen($hoTen) < 4 || preg_match('/^[\p{L}\s]+$/u', $hoTen) !== 1) {
        $loi['hoTen'] = 'Họ tên phải từ 4 ký tự, chỉ chứa chữ cái và khoảng trắng.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $loi['email'] = 'Email không hợp lệ.';
    }

    if (!in_array($khoaHoc, KHOA_HOC_HOP_LE, true)) {
        $loi['khoaHoc'] = 'Khóa học phải thuộc PLFD, FEND, PHPOOP hoặc MYSQL.';
    }

    if ($soThang === false || $soThang < 1 || $soThang > 12) {
        $loi['soThang'] = 'Số tháng phải là số nguyên từ 1 đến 12.';
    }

    if (!in_array($dongY, [true, 1, '1', 'on'], true)) {
        $loi['dongY'] = 'Bạn phải đồng ý với điều khoản đăng ký.';
    }

    return $loi;
}

$boHopLe = [
    'hoTen' => 'Nguyễn Minh Việt',
    'email' => 'viet.nm@example.com',
    'khoaHoc' => 'PLFD',
    'soThang' => '6',
    'dongY' => '1',
];

$boSaiNhieu = [
    'hoTen' => 'An 123',
    'email' => 'an@sai',
    'khoaHoc' => 'JAVA',
    'soThang' => '15',
    'dongY' => '0',
];

$boThieuTruong = [];

$kq1 = kiemTraDangKyKhoa($boHopLe);
$kq2 = kiemTraDangKyKhoa($boSaiNhieu);
$kq3 = kiemTraDangKyKhoa($boThieuTruong);

echo 'Bộ hợp lệ: ' . ($kq1 === [] ? 'OK' : count($kq1) . ' lỗi') . "\n";
echo 'Bộ sai nhiều trường: ' . count($kq2) . " lỗi\n";
print_r($kq2);
echo 'Bộ thiếu trường: ' . count($kq3) . " lỗi\n";
print_r($kq3);