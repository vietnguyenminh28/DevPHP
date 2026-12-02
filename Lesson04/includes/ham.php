<?php

declare(strict_types=1);

// ===== Các hằng số dùng chung của dự án =====
const TEN_TRUNG_TAM = 'Trung tâm đào tạo DevMaster';
const KHAU_HIEU = 'Learn To Work - Học để làm được việc';
const NAM_THANH_LAP = 2015;
const DIA_CHI = 'Hà Nội, Việt Nam';
const TEN_HE_THONG = 'DevMaster';

const TY_LE_GIAM_DANG_KY_SOM = 0.10;
const PHI_TAI_LIEU = 200_000;

const DIEM_DAT = 60;
const TY_TRONG_THUC_HANH = 0.5;
const TY_TRONG_QUA_TRINH = 0.5;

/** Thoát ký tự đặc biệt để hiển thị an toàn ra HTML. */
function h(?string $giaTri): string
{
    return htmlspecialchars($giaTri ?? '', ENT_QUOTES, 'UTF-8');
}

/** Định dạng số tiền kiểu Việt Nam: 12500000 -> "12.500.000 đ". */
function dinhDangTien(int|float $soTien): string
{
    return number_format($soTien, 0, ',', '.') . ' đ';
}

/** Mã học viên từ số thứ tự: 42 -> "HV00042". */
function taoMaHocVien(int $soThuTu): string
{
    return sprintf('HV%05d', $soThuTu);
}

/** Tuổi tính theo năm hiện tại. */
function tinhTuoi(int $namSinh): int
{
    return (int) date('Y') - $namSinh;
}

/** Tiền được giảm khi đăng ký sớm. */
function tinhTienGiam(int $hocPhiGoc, bool $dangKySom): int
{
    return $dangKySom ? (int) round($hocPhiGoc * TY_LE_GIAM_DANG_KY_SOM) : 0;
}

/** Tổng học viên phải đóng = học phí gốc - giảm giá + phí tài liệu. */
function tinhTongPhaiDong(int $hocPhiGoc, bool $dangKySom): int
{
    return $hocPhiGoc - tinhTienGiam($hocPhiGoc, $dangKySom) + PHI_TAI_LIEU;
}

/** Điểm tổng kết thang 100 từ điểm thực hành và điểm quá trình. */
function tinhTongKet(float $diemThucHanh, float $diemQuaTrinh): float
{
    return $diemThucHanh * TY_TRONG_THUC_HANH + $diemQuaTrinh * TY_TRONG_QUA_TRINH;
}

/** Xếp loại học lực theo điểm tổng kết. */
function xepLoai(float $diem): string
{
    return match (true) {
        $diem >= 85 => 'Giỏi',
        $diem >= 70 => 'Khá',
        $diem >= DIEM_DAT => 'Trung bình',
        default => 'Chưa đạt',
    };
}

/** Định dạng số thập phân kiểu Việt Nam: 81.75 -> "81,75". */
function dinhDangSo(float $so, int $soLe = 2): string
{
    return number_format($so, $soLe, ',', '.');
}

// ===== Hàm xử lý chuỗi (bổ sung ở bài CB03) =====

/** Bỏ dấu tiếng Việt: "Đặng Quốc Huy" -> "Dang Quoc Huy". */
function boDauTiengViet(string $chuoi): string
{
    $co = mb_str_split('àáảãạăằắẳẵặâầấẩẫậèéẻẽẹêềếểễệìíỉĩịòóỏõọôồốổỗộơờớởỡợùúủũụưừứửữựỳýỷỹỵđ');
    $khong = mb_str_split('aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd');
    $bang = array_combine($co, $khong);
    $bang += array_combine(array_map('mb_strtoupper', $co), array_map('strtoupper', $khong));
    return strtr($chuoi, $bang);
}

/** Tạo slug dùng trong địa chỉ web: "Đặng Quốc Huy" -> "dang-quoc-huy". */
function taoSlug(string $chuoi): string
{
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(boDauTiengViet($chuoi)));
    return trim((string) $slug, '-');
}

/** Chuẩn hóa họ tên: bỏ khoảng trắng thừa, viết hoa chữ cái đầu mỗi từ. */
function chuanHoaHoTen(string $hoTen): string
{
    $gon = trim((string) preg_replace('/\s+/u', ' ', $hoTen));
    return mb_convert_case($gon, MB_CASE_TITLE, 'UTF-8');
}

/** Viết tắt họ tên: "Nguyễn Văn An" -> "N.V. An". */
function vietTatHoTen(string $hoTen): string
{
    $tu = explode(' ', chuanHoaHoTen($hoTen));
    $ten = array_pop($tu);
    $chuCai = array_map(fn(string $t): string => mb_substr($t, 0, 1) . '.', $tu);
    return $chuCai === [] ? $ten : implode('', $chuCai) . ' ' . $ten;
}

/** Che email: "an.nguyen@example.com" -> "an***@example.com". */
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

/** Số điện thoại di động Việt Nam: 10 số bắt đầu 03, 05, 07, 08, 09 hoặc +84. */
function laSoDienThoaiVN(string $sdt): bool
{
    return preg_match('/^(0|\+84)(3|5|7|8|9)\d{8}$/', $sdt) === 1;
}

