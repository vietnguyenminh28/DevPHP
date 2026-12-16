<?php

declare(strict_types=1);

namespace App\Contract;

use App\Model\KhoaHoc;

interface TinhPhi
{
    /** Tên chính sách để hiển thị. */
    public function ten(): string;

    /** Học phí phải đóng cho một khóa học (chưa gồm phí tài liệu). */
    public function hocPhiPhaiDong(KhoaHoc $khoaHoc): int;
}
