<?php

declare(strict_types=1);

namespace App\Mail;

use InvalidArgumentException;

final class ThuDienTu
{
    public function __construct(
        public readonly string $nguoiNhan,
        public readonly string $tenNguoiNhan,
        public readonly string $tieuDe,
        public readonly string $noiDungText,
        public readonly string $noiDungHtml = '',
    ) {
        if (filter_var($nguoiNhan, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException("Địa chỉ email không hợp lệ: {$nguoiNhan}");
        }
        if (trim($tieuDe) === '') {
            throw new InvalidArgumentException('Tiêu đề thư không được rỗng.');
        }
    }
}
