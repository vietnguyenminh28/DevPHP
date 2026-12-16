<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

enum TrangThaiLop: string
{
    case SapMo = 'Sắp mở';
    case DangHoc = 'Đang học';
    case KetThuc = 'Kết thúc';

    public static function tuNgay(DateTimeImmutable $batDau, DateTimeImmutable $ketThuc, DateTimeImmutable $now): self
    {
        return match (true) {
            $now < $batDau => self::SapMo,
            $now > $ketThuc => self::KetThuc,
            default => self::DangHoc,
        };
    }

    public function conNhanDangKy(): bool
    {
        return $this !== self::KetThuc;
    }
}