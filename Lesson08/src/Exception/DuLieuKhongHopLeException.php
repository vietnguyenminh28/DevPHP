<?php

declare(strict_types=1);

namespace App\Exception;

/** Dữ liệu đầu vào không hợp lệ, mang theo mảng lỗi từng trường. Tương ứng HTTP 422. */
final class DuLieuKhongHopLeException extends QlttException
{
    /**
     * @param array<string, string> $cacLoi
     */
    public function __construct(
        private readonly array $cacLoi,
        string $thongDiep = 'Dữ liệu không hợp lệ.',
    ) {
        parent::__construct($thongDiep, 422);
    }

    /** @return array<string, string> */
    public function cacLoi(): array
    {
        return $this->cacLoi;
    }

    public function thongDiepNguoiDung(): string
    {
        return 'Dữ liệu gửi lên chưa hợp lệ. Vui lòng kiểm tra lại.';
    }
}
