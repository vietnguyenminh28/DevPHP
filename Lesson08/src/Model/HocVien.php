<?php

declare(strict_types=1);

namespace App\Model;

use App\Concern\CoDauThoiGian;
use InvalidArgumentException;

class HocVien extends NguoiDung
{
    use CoDauThoiGian;

    protected const string TIEN_TO = 'HV';
    public const float TY_TRONG_THUC_HANH = 0.5;
    public const float TY_TRONG_QUA_TRINH = 0.5;

    private float $thucHanh;
    private float $quaTrinh;

    public function __construct(
        int $id,
        string $hoTen,
        ?string $email,
        int $namSinh,
        public readonly string $lop,
        float $thucHanh = 0.0,
        float $quaTrinh = 0.0,
        public readonly ?string $anh = null,
    ) {
        parent::__construct($id, $hoTen, $email, $namSinh);
        $this->ganDiem($thucHanh, $quaTrinh);
        $this->danhDauTao();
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

    /** Cập nhật điểm: chỉ nhận giá trị từ 0 đến 100, rồi ghi lại thời điểm cập nhật. */
    public function capNhatDiem(float $thucHanh, float $quaTrinh): void
    {
        $this->ganDiem($thucHanh, $quaTrinh);
        $this->chamCapNhat();
    }

    private function ganDiem(float $thucHanh, float $quaTrinh): void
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

    public function vaiTro(): string
    {
        return 'Học viên';
    }

    /** Mã học viên dạng HV00042 (dùng chung maDinhDanh của lớp cha). */
    public function maHocVien(): string
    {
        return $this->maDinhDanh();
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