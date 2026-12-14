<?php

declare(strict_types=1);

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
