<?php

declare(strict_types=1);

namespace App\Policy;

use App\Contract\TinhPhi;
use App\Model\KhoaHoc;
use UnexpectedValueException;

abstract class ChinhSachPhiGiam implements TinhPhi
{
    /** Tỷ lệ giảm từ 0 đến 1 cho khóa học này. */
    abstract protected function tyLeGiam(KhoaHoc $khoaHoc): float;

    /** `final`: mọi chính sách dùng đúng một công thức, lớp con không được thay đổi. */
    final public function hocPhiPhaiDong(KhoaHoc $khoaHoc): int
    {
        $ty = $this->tyLeGiam($khoaHoc);
        if ($ty < 0 || $ty > 1) {
            throw new UnexpectedValueException("Tỷ lệ giảm phải từ 0 đến 1, nhận được {$ty}.");
        }
        return $khoaHoc->hocPhi - (int) round($khoaHoc->hocPhi * $ty);
    }

    public function __toString(): string
    {
        return $this->ten();
    }
}
