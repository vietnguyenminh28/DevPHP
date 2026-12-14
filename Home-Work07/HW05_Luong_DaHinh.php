<?php

declare(strict_types=1);

abstract class NhanVien
{
    public const int NGUONG_MIEN_THUE = 11_000_000;
    public const float THUE_SUAT = 0.10;

    public function __construct(
        public readonly string $hoTen,
    ) {
    }

    abstract public function luong(): int;

    abstract public function moTaChiTiet(): string;

    final public function thue(): int
    {
        $phanVuot = $this->luong() - self::NGUONG_MIEN_THUE;
        if ($phanVuot <= 0) {
            return 0;
        }
        return (int) round($phanVuot * self::THUE_SUAT);
    }

    final public function thucLinh(): int
    {
        return $this->luong() - $this->thue();
    }
}

class NhanVienCoDinh extends NhanVien
{
    public function __construct(
        string $hoTen,
        protected readonly int $luongCoDinh,
    ) {
        parent::__construct($hoTen);
        if ($luongCoDinh < 0) {
            throw new InvalidArgumentException('Lương cố định không được âm.');
        }
    }

    public function luong(): int
    {
        return $this->luongCoDinh;
    }

    public function moTaChiTiet(): string
    {
        return 'Cố định ' . number_format($this->luongCoDinh, 0, ',', '.');
    }
}

final class NhanVienGio extends NhanVien
{
    public function __construct(
        string $hoTen,
        public readonly int $soGio,
        public readonly int $donGia,
    ) {
        parent::__construct($hoTen);
        if ($soGio < 0 || $donGia < 0) {
            throw new InvalidArgumentException('Số giờ và đơn giá không được âm.');
        }
    }

    public function luong(): int
    {
        return $this->soGio * $this->donGia;
    }

    public function moTaChiTiet(): string
    {
        return sprintf(
            '%d giờ x %s',
            $this->soGio,
            number_format($this->donGia, 0, ',', '.'),
        );
    }
}

final class QuanLy extends NhanVienCoDinh
{
    public function __construct(
        string $hoTen,
        int $luongCoDinh,
        public readonly int $thuong,
    ) {
        parent::__construct($hoTen, $luongCoDinh);
        if ($thuong < 0) {
            throw new InvalidArgumentException('Tiền thưởng không được âm.');
        }
    }

    public function luong(): int
    {
        return parent::luong() + $this->thuong;
    }

    public function moTaChiTiet(): string
    {
        return sprintf(
            '%s + thưởng %s',
            number_format($this->luongCoDinh, 0, ',', '.'),
            number_format($this->thuong, 0, ',', '.'),
        );
    }
}

$an = new NhanVienCoDinh('An', 9_000_000);
$binh = new NhanVienGio('Bình', 120, 120_000);
$cuong = new QuanLy('Cường', 15_000_000, 3_000_000);

assert($an->thue() === 0, 'Thuế phải bằng 0 khi lương dưới ngưỡng 11.000.000.');
assert($cuong->thucLinh() === 17_300_000, 'Thực lĩnh của quản lý Cường phải là 17.300.000.');

/** @var list<NhanVien> $dsNhanVien */
$dsNhanVien = [$an, $binh, $cuong];

$tongQuyLuong = 0;
echo "=== BẢNG LƯƠNG NHÂN VIÊN ===\n";
foreach ($dsNhanVien as $nv) {
    $luong = $nv->luong();
    $thue = $nv->thue();
    $thucLinh = $nv->thucLinh();
    $tongQuyLuong += $luong;

    echo sprintf(
        "%s (%s): lương %s, thuế %s, thực lĩnh %s\n",
        $nv->hoTen,
        $nv->moTaChiTiet(),
        number_format($luong, 0, ',', '.'),
        number_format($thue, 0, ',', '.'),
        number_format($thucLinh, 0, ',', '.'),
    );
}

echo 'Tổng quỹ lương: ', number_format($tongQuyLuong, 0, ',', '.'), " đ\n";
