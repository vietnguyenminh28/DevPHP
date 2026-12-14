<?php

declare(strict_types=1);

trait GhiNhatKy
{
    /** @var list<string> */
    private array $nhatKy = [];

    private static int $tongSoDong = 0;

    abstract protected function tenDoiTuong(): string;

    protected function ghi(string $noiDung): void
    {
        $this->nhatKy[] = sprintf('[%s] %s', $this->tenDoiTuong(), $noiDung);
        self::$tongSoDong++;
    }

    /** @return list<string> */
    public function nhatKy(): array
    {
        return $this->nhatKy;
    }

    public static function tongSoDong(): int
    {
        return self::$tongSoDong;
    }
}

final class TaiKhoan
{
    use GhiNhatKy;

    private int $soDu;

    public function __construct(
        public readonly string $soTaiKhoan,
        public readonly string $chuTaiKhoan,
        int $soDuBanDau = 0,
    ) {
        if ($soDuBanDau < 0) {
            throw new InvalidArgumentException('Số dư ban đầu không được âm.');
        }
        $this->soDu = $soDuBanDau;
    }

    protected function tenDoiTuong(): string
    {
        return "Tài khoản {$this->soTaiKhoan} ({$this->chuTaiKhoan})";
    }

    public function nap(int $soTien): void
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền nạp phải lớn hơn 0.');
        }
        $this->soDu += $soTien;
        $this->ghi(sprintf(
            'Nạp %s đ, số dư mới: %s đ',
            number_format($soTien, 0, ',', '.'),
            number_format($this->soDu, 0, ',', '.'),
        ));
    }

    public function soDu(): int
    {
        return $this->soDu;
    }
}

final class SanPham
{
    use GhiNhatKy;

    private int $gia;

    public function __construct(
        public readonly string $ma,
        public readonly string $ten,
        int $giaBanDau,
    ) {
        if ($giaBanDau < 0) {
            throw new InvalidArgumentException('Giá sản phẩm không được âm.');
        }
        $this->gia = $giaBanDau;
    }

    protected function tenDoiTuong(): string
    {
        return "Sản phẩm {$this->ma} ({$this->ten})";
    }

    public function doiGia(int $giaMoi): void
    {
        if ($giaMoi < 0) {
            throw new InvalidArgumentException('Giá mới không được âm.');
        }
        $giaCu = $this->gia;
        $this->gia = $giaMoi;
        $this->ghi(sprintf(
            'Đổi giá từ %s đ thành %s đ',
            number_format($giaCu, 0, ',', '.'),
            number_format($giaMoi, 0, ',', '.'),
        ));
    }

    public function gia(): int
    {
        return $this->gia;
    }
}

$taiKhoan = new TaiKhoan('TK001', 'Nguyễn Văn An', 1_000_000);
$taiKhoan->nap(500_000);
$taiKhoan->nap(1_500_000);

$sanPham = new SanPham('SP01', 'Khóa học PHP OOP', 3_200_000);
$sanPham->doiGia(2_900_000);

assert(count($taiKhoan->nhatKy()) === 2, 'Nhật ký tài khoản phải có 2 dòng.');
assert(count($sanPham->nhatKy()) === 1, 'Nhật ký sản phẩm phải có 1 dòng.');
assert(TaiKhoan::tongSoDong() === 2, 'TaiKhoan::tongSoDong() phải bằng 2.');
assert(SanPham::tongSoDong() === 1, 'SanPham::tongSoDong() phải bằng 1.');

echo "Nhật ký tài khoản (" . TaiKhoan::tongSoDong() . " dòng):\n";
foreach ($taiKhoan->nhatKy() as $dong) {
    echo "  - {$dong}\n";
}

echo "Nhật ký sản phẩm (" . SanPham::tongSoDong() . " dòng):\n";
foreach ($sanPham->nhatKy() as $dong) {
    echo "  - {$dong}\n";
}
