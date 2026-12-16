<?php

declare(strict_types=1);

namespace App\Log;

enum MucLog: int
{
    case Debug = 100;
    case ThongTin = 200;
    case CanhBao = 300;
    case Loi = 400;

    public function nhan(): string
    {
        return match ($this) {
            self::Debug => 'DEBUG',
            self::ThongTin => 'INFO',
            self::CanhBao => 'WARNING',
            self::Loi => 'ERROR',
        };
    }

    public static function tuChuoi(string $ten): self
    {
        return match (strtolower(trim($ten))) {
            'debug' => self::Debug,
            'info', 'thongtin', 'thong_tin' => self::ThongTin,
            'warning', 'canhbao', 'canh_bao' => self::CanhBao,
            'error', 'loi' => self::Loi,
            default => self::ThongTin,
        };
    }
}
