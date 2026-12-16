<?php

declare(strict_types=1);

namespace App\Exception;

/** Không tìm thấy đối tượng theo mã (khóa học, học viên...). Tương ứng HTTP 404. */
final class KhongTimThayException extends QlttException
{
    public static function theoMa(string $loai, string $ma): self
    {
        return new self(sprintf('Không tìm thấy %s có mã "%s".', $loai, $ma), 404);
    }

    public function thongDiepNguoiDung(): string
    {
        return 'Không tìm thấy nội dung bạn yêu cầu.';
    }
}
