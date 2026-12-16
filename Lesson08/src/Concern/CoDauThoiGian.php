<?php

declare(strict_types=1);

namespace App\Concern;

use DateTimeImmutable;

trait CoDauThoiGian
{
    private ?DateTimeImmutable $taoLuc = null;
    private ?DateTimeImmutable $capNhatLuc = null;

    /** Ghi thời điểm tạo (cũng là thời điểm cập nhật đầu tiên). */
    protected function danhDauTao(?DateTimeImmutable $luc = null): void
    {
        $this->taoLuc = $luc ?? new DateTimeImmutable();
        $this->capNhatLuc = $this->taoLuc;
    }

    /** Gọi mỗi khi dữ liệu của đối tượng thay đổi. */
    protected function chamCapNhat(?DateTimeImmutable $luc = null): void
    {
        $this->capNhatLuc = $luc ?? new DateTimeImmutable();
    }

    public function taoLuc(): ?DateTimeImmutable
    {
        return $this->taoLuc;
    }

    public function capNhatLuc(): ?DateTimeImmutable
    {
        return $this->capNhatLuc;
    }

    public function daSuaSauKhiTao(): bool
    {
        return $this->taoLuc !== null && $this->capNhatLuc > $this->taoLuc;
    }
}
