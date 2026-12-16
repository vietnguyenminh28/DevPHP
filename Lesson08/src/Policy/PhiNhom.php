<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\KhoaHoc;
use InvalidArgumentException;

final class PhiNhom extends ChinhSachPhiGiam
{
    public const float GIAM_MOI_NGUOI = 0.05;
    public const float GIAM_TOI_DA = 0.20;

    public function __construct(private readonly int $soNguoi)
    {
        if ($soNguoi < 1) {
            throw new InvalidArgumentException('Nhóm phải có ít nhất 1 người.');
        }
    }

    public function ten(): string
    {
        return "Nhóm {$this->soNguoi} người";
    }

    protected function tyLeGiam(KhoaHoc $khoaHoc): float
    {
        return min(self::GIAM_TOI_DA, self::GIAM_MOI_NGUOI * ($this->soNguoi - 1));
    }
}
