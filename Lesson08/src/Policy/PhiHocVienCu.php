<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\KhoaHoc;

final class PhiHocVienCu extends ChinhSachPhiGiam
{
    public const float TY_LE_GIAM = 0.15;

    public function ten(): string
    {
        return 'Học viên cũ';
    }

    protected function tyLeGiam(KhoaHoc $khoaHoc): float
    {
        return self::TY_LE_GIAM;
    }
}
