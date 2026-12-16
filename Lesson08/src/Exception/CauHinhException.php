<?php

declare(strict_types=1);

namespace App\Exception;

/** Thiếu hoặc sai cấu hình hệ thống (.env, khóa bắt buộc...). Tương ứng HTTP 500. */
final class CauHinhException extends QlttException
{
    public static function thieuKhoa(string $khoa): self
    {
        return new self(sprintf('Thiếu biến cấu hình bắt buộc: %s.', $khoa), 500);
    }

    public static function giaTriSai(string $khoa, string $kieuMongDoi, string $giaTri): self
    {
        return new self(
            sprintf('Biến cấu hình %s phải là %s, nhận được "%s".', $khoa, $kieuMongDoi, $giaTri),
            500
        );
    }

    public function thongDiepNguoiDung(): string
    {
        return 'Hệ thống đang gặp trục trặc cấu hình. Vui lòng thử lại sau.';
    }
}
