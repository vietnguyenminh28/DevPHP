<?php

declare(strict_types=1);

enum PhuongThucThanhToan: string
{
    case TienMat = 'tien_mat';
    case ChuyenKhoan = 'chuyen_khoan';
    case TheTinDung = 'the_tin_dung';

    public function nhan(): string
    {
        return match ($this) {
            self::TienMat => 'Tiền mặt',
            self::ChuyenKhoan => 'Chuyển khoản',
            self::TheTinDung => 'Thẻ tín dụng',
        };
    }

    public function tyLePhi(): float
    {
        return match ($this) {
            self::TienMat => 0.0,
            self::ChuyenKhoan => 0.005,
            self::TheTinDung => 0.02,
        };
    }

    public function tinhPhi(int $soTien): int
    {
        return (int) round($soTien * $this->tyLePhi());
    }

    public static function tuChuoi(string $chuoi): ?self
    {
        return self::tryFrom(strtolower(trim($chuoi)));
    }
}

$hocPhi = 12_500_000;
foreach (PhuongThucThanhToan::cases() as $pt) {
    $phi = $pt->tinhPhi($hocPhi);
    $tong = $hocPhi + $phi;
    echo $pt->nhan(), ': Phí ', number_format($phi, 0, ',', '.'), ' đ; Tổng ', number_format($tong, 0, ',', '.'), " đ\n";
}

echo "tuChuoi('momo'): ";
var_dump(PhuongThucThanhToan::tuChuoi('momo'));