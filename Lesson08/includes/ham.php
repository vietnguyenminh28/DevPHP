<?php

declare(strict_types=1);

const TEN_TRUNG_TAM = 'Trung tâm đào tạo DevMaster';
const KHAU_HIEU = 'Learn To Work - Học để làm được việc';
const NAM_THANH_LAP = 2015;
const DIA_CHI = 'Hà Nội, Việt Nam';
const TEN_HE_THONG = 'DevMaster';

const TY_LE_GIAM_DANG_KY_SOM = 0.10;
const PHI_TAI_LIEU = 200_000;

function h(?string $giaTri): string
{
    return htmlspecialchars($giaTri ?? '', ENT_QUOTES, 'UTF-8');
}

function dinhDangTien(int|float $soTien): string
{
    return number_format($soTien, 0, ',', '.') . ' đ';
}

function taoMaHocVien(int $soThuTu): string
{
    return sprintf('HV%05d', $soThuTu);
}

function tinhTuoi(int $namSinh): int
{
    return (int) date('Y') - $namSinh;
}

function tinhTienGiam(int $hocPhiGoc, bool $dangKySom): int
{
    return $dangKySom ? (int) round($hocPhiGoc * TY_LE_GIAM_DANG_KY_SOM) : 0;
}

function tinhTongPhaiDong(int $hocPhiGoc, bool $dangKySom): int
{
    return $hocPhiGoc - tinhTienGiam($hocPhiGoc, $dangKySom) + PHI_TAI_LIEU;
}

function dinhDangSo(float $so, int $soLe = 2): string
{
    return number_format($so, $soLe, ',', '.');
}

function boDauTiengViet(string $chuoi): string
{
    $co = mb_str_split('àáảãạăằắẳẵặâầấẩẫậèéẻẽẹêềếểễệìíỉĩịòóỏõọôồốổỗộơờớởỡợùúủũụưừứửữựỳýỷỹỵđ');
    $khong = mb_str_split('aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd');
    $bang = array_combine($co, $khong);
    $bang += array_combine(array_map('mb_strtoupper', $co), array_map('strtoupper', $khong));
    return strtr($chuoi, $bang);
}

function taoSlug(string $chuoi): string
{
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(boDauTiengViet($chuoi)));
    return trim((string) $slug, '-');
}

function chuanHoaHoTen(string $hoTen): string
{
    $gon = trim((string) preg_replace('/\s+/u', ' ', $hoTen));
    return mb_convert_case($gon, MB_CASE_TITLE, 'UTF-8');
}

function vietTatHoTen(string $hoTen): string
{
    $tu = explode(' ', chuanHoaHoTen($hoTen));
    $ten = array_pop($tu);
    $chuCai = array_map(fn(string $t): string => mb_substr($t, 0, 1) . '.', $tu);
    return $chuCai === [] ? $ten : implode('', $chuCai) . ' ' . $ten;
}

function cheEmail(?string $email): string
{
    if ($email === null || !str_contains($email, '@')) {
        return 'Chưa cập nhật';
    }
    [$truocAt, $sauAt] = explode('@', $email, 2);
    return mb_substr($truocAt, 0, 2) . '***@' . $sauAt;
}

function laEmailHopLe(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function laSoDienThoaiVN(string $sdt): bool
{
    return preg_match('/^(0|\+84)(3|5|7|8|9)\d{8}$/', $sdt) === 1;
}