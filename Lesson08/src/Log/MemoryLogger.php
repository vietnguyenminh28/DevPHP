<?php

declare(strict_types=1);

namespace App\Log;

/** Logger lưu trong bộ nhớ để kiểm tra nội dung log khi viết unit test. */
final class MemoryLogger extends LoggerCoBan
{
    /** @var list<array{muc: MucLog, thongDiep: string, nguCanh: array<string, mixed>}> */
    private array $cacDong = [];

    public function ghi(MucLog $muc, string $thongDiep, array $nguCanh = []): void
    {
        $this->cacDong[] = [
            'muc' => $muc,
            'thongDiep' => $thongDiep,
            'nguCanh' => $nguCanh,
        ];
    }

    /** @return list<array{muc: MucLog, thongDiep: string, nguCanh: array<string, mixed>}> */
    public function cacDong(): array
    {
        return $this->cacDong;
    }

    public function xoa(): void
    {
        $this->cacDong = [];
    }
}
