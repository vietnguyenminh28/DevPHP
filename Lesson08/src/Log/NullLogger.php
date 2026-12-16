<?php

declare(strict_types=1);

namespace App\Log;

/** Logger rỗng dùng khi kiểm thử (không ghi ra đâu). */
final class NullLogger extends LoggerCoBan
{
    public function ghi(MucLog $muc, string $thongDiep, array $nguCanh = []): void
    {
    }
}
