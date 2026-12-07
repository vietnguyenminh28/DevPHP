<?php

declare(strict_types=1);

function kiemTraDangKy(array $post, array $dsLop): array
{
    $loi = [];
    $hoTen = chuanHoaHoTen((string) ($post['hoTen'] ?? ''));
    $email = strtolower(trim((string) ($post['email'] ?? '')));
    $sdt = preg_replace('/[\s.\-]/', '', (string) ($post['sdt'] ?? ''));
    $namSinh = filter_var($post['namSinh'] ?? '', FILTER_VALIDATE_INT);
    $lop = (string) ($post['lop'] ?? '');

    if ($hoTen === '' || mb_strlen($hoTen) < 4) {
        $loi['hoTen'] = 'Họ tên phải có ít nhất 4 ký tự.';
    }
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $loi['email'] = 'Email không hợp lệ.';
    }
    if ($sdt === '' || !laSoDienThoaiVN((string) $sdt)) {
        $loi['sdt'] = 'Số điện thoại di động Việt Nam không hợp lệ.';
    }
    $namHienTai = (int) date('Y');
    if ($namSinh === false || $namSinh < $namHienTai - 70 || $namSinh > $namHienTai - 15) {
        $loi['namSinh'] = 'Năm sinh phải cho độ tuổi từ 15 đến 70.';
    }
    if (!in_array($lop, $dsLop, true)) {
        $loi['lop'] = 'Vui lòng chọn một lớp trong danh sách.';
    }

    return [
        'loi' => $loi,
        'dl' => [
            'hoTen' => $hoTen,
            'email' => $email === '' ? null : $email,
            'sdt' => (string) $sdt,
            'namSinh' => $namSinh === false ? 0 : $namSinh,
            'lop' => $lop,
        ],
    ];
}

function xuLyAnhDaiDien(?array $file, string $thuMuc): array
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ten' => null, 'loi' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ten' => null, 'loi' => 'Tải ảnh lên thất bại (mã lỗi ' . $file['error'] . ').'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['ten' => null, 'loi' => 'Ảnh không được vượt quá 2 MB.'];
    }
    $choPhep = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $loaiThat = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($choPhep[$loaiThat])) {
        return ['ten' => null, 'loi' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WebP.'];
    }
    $ten = bin2hex(random_bytes(8)) . '.' . $choPhep[$loaiThat];
    if (!move_uploaded_file($file['tmp_name'], $thuMuc . $ten)) {
        return ['ten' => null, 'loi' => 'Không lưu được ảnh lên máy chủ.'];
    }
    return ['ten' => $ten, 'loi' => null];
}