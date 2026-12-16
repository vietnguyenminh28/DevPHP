<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\HocVien;
use App\Model\KhoaHoc;
use App\Model\XepLoai;

final class PhiHocBong extends ChinhSachPhiGiam
{
    public const float TY_LE_GIOI = 0.30;
    public const float TY_LE_KHA = 0.15;

    public function __construct(
        private readonly HocVien $hocVien,
    ) {
    }

    public function ten(): string
    {
        return "Học bổng ({$this->hocVien->xepLoai()->value})";
    }

    protected function tyLeGiam(KhoaHoc $khoaHoc): float
    {
        return match ($this->hocVien->xepLoai()) {
            XepLoai::Gioi => self::TY_LE_GIOI,
            XepLoai::Kha => self::TY_LE_KHA,
            default => 0.0,
        };
    }
}
