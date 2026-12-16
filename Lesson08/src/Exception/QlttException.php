<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

/** Lớp gốc của mọi ngoại lệ do ứng dụng QLTT chủ động ném ra. Bắt lớp này để xử lý "lỗi của ta". */
class QlttException extends RuntimeException
{
    /** Thông điệp an toàn để hiển thị cho người dùng (không lộ chi tiết kỹ thuật). */
    public function thongDiepNguoiDung(): string
    {
        return 'Đã xảy ra lỗi. Vui lòng thử lại sau.';
    }
}
