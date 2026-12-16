<?php

declare(strict_types=1);

namespace App\Model;

use App\Contract\TinhPhi;
use InvalidArgumentException;

final class KhoaHoc
{
    public const int PHI_TAI_LIEU = 200_000;
    public const float TY_LE_GIAM_DANG_KY_SOM = 0.10;

    public function __construct(
        public readonly string $ma,
        public readonly string $ten,
        public readonly int $soGio,
        public readonly int $hocPhi,
    ) {
        if ($soGio <= 0 || $hocPhi < 0) {
            throw new InvalidArgumentException('Số giờ phải lớn hơn 0 và học phí không âm.');
        }
    }

    public static function tuMang(array $dl): self
    {
        return new self($dl['ma'], $dl['ten'], $dl['soGio'], $dl['hocPhi']);
    }

    public function donGiaMotGio(): float
    {
        return $this->hocPhi / $this->soGio;
    }

    public function tienGiam(bool $dangKySom): int
    {
        return $dangKySom ? (int) round($this->hocPhi * self::TY_LE_GIAM_DANG_KY_SOM) : 0;
    }

    public function tongPhaiDong(bool $dangKySom): int
    {
        return $this->hocPhi - $this->tienGiam($dangKySom) + self::PHI_TAI_LIEU;
    }

    /** Tổng phải đóng theo một chính sách bất kỳ (đa hình): không cần biết đó là chính sách nào. */
    public function tongPhaiDongTheo(TinhPhi $chinhSach): int
    {
        return $chinhSach->hocPhiPhaiDong($this) + self::PHI_TAI_LIEU;
    }
}