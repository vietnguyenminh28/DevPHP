<?php

declare(strict_types=1);

namespace App\Log;

/** Lớp cơ sở dùng chung các phương thức tiện ích cho mọi logger. */
abstract class LoggerCoBan implements LoggerInterface
{
    public function debug(string $thongDiep, array $nguCanh = []): void
    {
        $this->ghi(MucLog::Debug, $thongDiep, $nguCanh);
    }

    public function thongTin(string $thongDiep, array $nguCanh = []): void
    {
        $this->ghi(MucLog::ThongTin, $thongDiep, $nguCanh);
    }

    public function canhBao(string $thongDiep, array $nguCanh = []): void
    {
        $this->ghi(MucLog::CanhBao, $thongDiep, $nguCanh);
    }

    public function loi(string $thongDiep, array $nguCanh = []): void
    {
        $this->ghi(MucLog::Loi, $thongDiep, $nguCanh);
    }
}
