<?php

declare(strict_types=1);

namespace App\Model;

enum XepLoai: string
{
    case Gioi = 'Giỏi';
    case Kha = 'Khá';
    case TrungBinh = 'Trung bình';
    case ChuaDat = 'Chưa đạt';

    public const float DIEM_DAT = 60.0;

    public static function tuDiem(float $diem): self
    {
        return match (true) {
            $diem >= 85 => self::Gioi,
            $diem >= 70 => self::Kha,
            $diem >= self::DIEM_DAT => self::TrungBinh,
            default => self::ChuaDat,
        };
    }

    public function laDat(): bool
    {
        return $this !== self::ChuaDat;
    }

    public function lopCss(): string
    {
        return $this->laDat() ? 'nhan-dat' : 'nhan-chua-dat';
    }
}   