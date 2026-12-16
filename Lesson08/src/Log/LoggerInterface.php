<?php

declare(strict_types=1);

namespace App\Log;

interface LoggerInterface
{
    /** @param array<string, mixed> $nguCanh */
    public function ghi(MucLog $muc, string $thongDiep, array $nguCanh = []): void;

    /** @param array<string, mixed> $nguCanh */
    public function debug(string $thongDiep, array $nguCanh = []): void;

    /** @param array<string, mixed> $nguCanh */
    public function thongTin(string $thongDiep, array $nguCanh = []): void;

    /** @param array<string, mixed> $nguCanh */
    public function canhBao(string $thongDiep, array $nguCanh = []): void;

    /** @param array<string, mixed> $nguCanh */
    public function loi(string $thongDiep, array $nguCanh = []): void;
}
