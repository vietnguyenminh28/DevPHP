<?php

declare(strict_types=1);

namespace App\Policy;

use App\Model\KhoaHoc;

final class PhiNiemYet extends ChinhSachPhiGiam
{
    public function ten(): string
    {
        return 'Niêm yết';
    }

    protected function tyLeGiam(KhoaHoc $khoaHoc): float
    {
        return 0.0;
    }
}
