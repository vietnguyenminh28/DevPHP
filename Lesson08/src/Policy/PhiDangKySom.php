<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\KhoaHoc;

final class PhiDangKySom extends ChinhSachPhiGiam
{
    public function ten(): string
    {
        return 'Đăng ký sớm';
    }

    protected function tyLeGiam(KhoaHoc $khoaHoc): float
    {
        return KhoaHoc::TY_LE_GIAM_DANG_KY_SOM;
    }
}
