<?php

declare(strict_types=1);

interface ThanhToan
{
    public function ten(): string;

    /** Trả về tổng số tiền phải trả gồm phí. */
    public function thanhToan(int $soTien): int;
}

interface CoHoanTien extends ThanhToan
{
    /** Trả về số tiền hoàn tối đa theo số tiền đơn hàng ban đầu. */
    public function hoanTienToiDa(int $soTien): int;
}

final class TienMat implements ThanhToan
{
    public function ten(): string
    {
        return 'Tiền mặt';
    }

    public function thanhToan(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
        }
        return $soTien;
    }
}

final class ChuyenKhoan implements CoHoanTien
{
    public const int PHI_CO_DINH = 5_000;

    public function ten(): string
    {
        return 'Chuyển khoản';
    }

    public function thanhToan(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
        }
        return $soTien + self::PHI_CO_DINH;
    }

    public function hoanTienToiDa(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền hoàn phải lớn hơn 0.');
        }
        return $soTien;
    }
}

final class TheTinDung implements CoHoanTien
{
    public const float TY_LE_PHI = 0.02;
    public const float TY_LE_HOAN = 0.98;

    public function ten(): string
    {
        return 'Thẻ tín dụng';
    }

    public function thanhToan(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
        }
        return $soTien + (int) round($soTien * self::TY_LE_PHI);
    }

    public function hoanTienToiDa(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền hoàn phải lớn hơn 0.');
        }
        return (int) round($soTien * self::TY_LE_HOAN);
    }
}

/** Cổng thứ tư thêm mới mà không cần sửa hàm xuLyDonHang(). */
final class ViDienTu implements CoHoanTien
{
    public const float TY_LE_PHI = 0.01;
    public const float TY_LE_HOAN = 0.95;

    public function ten(): string
    {
        return 'Ví điện tử';
    }

    public function thanhToan(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
        }
        return $soTien + (int) round($soTien * self::TY_LE_PHI);
    }

    public function hoanTienToiDa(int $soTien): int
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền hoàn phải lớn hơn 0.');
        }
        return (int) round($soTien * self::TY_LE_HOAN);
    }
}

function dinhDangTien(int $soTien): string
{
    return number_format($soTien, 0, ',', '.');
}

function xuLyDonHang(ThanhToan $cong, int $soTien): string
{
    $phaiTra = $cong->thanhToan($soTien);
    $dong = "{$cong->ten()} trả " . dinhDangTien($phaiTra) . ' đ';

    if ($cong instanceof CoHoanTien) {
        $hoan = $cong->hoanTienToiDa($soTien);
        $dong .= ', hoàn tối đa ' . dinhDangTien($hoan) . ' đ';
    }

    return $dong;
}

$tienMat = new TienMat();
$theTinDung = new TheTinDung();
assert($theTinDung->thanhToan(3_200_000) - 3_200_000 === 64_000, 'Phí thẻ tín dụng 2% của 3.200.000 phải là 64.000.');
assert(!($tienMat instanceof CoHoanTien), 'TienMat không được cài đặt CoHoanTien.');

$donHang = 3_200_000;
echo 'Đơn ' . dinhDangTien($donHang) . " đ:\n";

/** @var list<ThanhToan> $cacCong */
$cacCong = [$tienMat, new ChuyenKhoan(), $theTinDung, new ViDienTu()];

foreach ($cacCong as $cong) {
    echo '- ', xuLyDonHang($cong, $donHang), "\n";
}
