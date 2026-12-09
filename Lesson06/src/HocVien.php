<?php

declare(strict_types=1);

require_once __DIR__ . '/XepLoai.php';

class HocVien
{
    public const float TY_TRONG_THUC_HANH = 0.5;
    public const float TY_TRONG_QUA_TRINH = 0.5;

    private float $thucHanh;
    private float $quaTrinh;

    public function __construct(
        public readonly int $id,
        public readonly string $hoTen,
        public readonly ?string $email,
        public readonly int $namSinh,
        public readonly string $lop,
        float $thucHanh = 0.0,
        float $quaTrinh = 0.0,
        public readonly ?string $anh = null,
    ) {
        $this->capNhatDiem($thucHanh, $quaTrinh);
    }

    public static function tuMang(array $dl): self
    {
        return new self(
            (int) $dl['id'],
            $dl['hoTen'],
            $dl['email'] ?? null,
            (int) ($dl['namSinh'] ?? 2000),
            $dl['lop'],
            (float) ($dl['thucHanh'] ?? 0),
            (float) ($dl['quaTrinh'] ?? 0),
            $dl['anh'] ?? null,
        );
    }

    public function capNhatDiem(float $thucHanh, float $quaTrinh): void
    {
        foreach ([$thucHanh, $quaTrinh] as $diem) {
            if ($diem < 0 || $diem > 100) {
                throw new InvalidArgumentException("Điểm phải từ 0 đến 100, nhận được {$diem}.");
            }
        }
        $this->thucHanh = $thucHanh;
        $this->quaTrinh = $quaTrinh;
    }

    public function thucHanh(): float
    {
        return $this->thucHanh;
    }

    public function quaTrinh(): float
    {
        return $this->quaTrinh;
    }

    public function maHocVien(): string
    {
        return sprintf('HV%05d', $this->id);
    }

    public function tuoi(?int $namHienTai = null): int
    {
        return ($namHienTai ?? (int) date('Y')) - $this->namSinh;
    }

    public function tongKet(): float
    {
        return $this->thucHanh * self::TY_TRONG_THUC_HANH + $this->quaTrinh * self::TY_TRONG_QUA_TRINH;
    }

    public function xepLoai(): XepLoai
    {
        return XepLoai::tuDiem($this->tongKet());
    }

    public function daDat(): bool
    {
        return $this->xepLoai()->laDat();
    }
}