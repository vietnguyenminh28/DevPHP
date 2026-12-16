<?php

declare(strict_types=1);

namespace App\Exception;

use Throwable;

/** Gửi email thất bại (dùng ở Lab 5). Tương ứng HTTP 500. */
final class GuiMailException extends QlttException
{
    public static function thatBai(string $lyDo, ?Throwable $truoc = null): self
    {
        return new self(sprintf('Gửi mail thất bại: %s', $lyDo), 500, $truoc);
    }

    public function thongDiepNguoiDung(): string
    {
        return 'Không thể gửi email lúc này. Vui lòng thử lại sau.';
    }
}
