<?php

declare(strict_types=1);

class SanPham
{
    public function __construct(
        public readonly string $ten,
        public readonly int $gia,
    ) {
        if ($gia < 0) {
            throw new InvalidArgumentException('Giá sản phẩm không được âm.');
        }
    }

    public function withGia(int $giaMoi): static
    {
        return new static($this->ten, $giaMoi);
    }

    public function giamGia(float $tyLe): static
    {
        if ($tyLe < 0 || $tyLe > 1) {
            throw new InvalidArgumentException('Tỷ lệ giảm giá phải từ 0 đến 1.');
        }
        $giaMoi = (int) round($this->gia * (1 - $tyLe));
        return $this->withGia($giaMoi);
    }
}

$a = new SanPham('Khóa học PHP', 200_000);
$b = $a->giamGia(0.10);

echo 'Giá gốc ($a): ', number_format($a->gia, 0, ',', '.'), " đ\n";
echo 'Giá sau giảm 10% ($b): ', number_format($b->gia, 0, ',', '.'), " đ\n";
echo '$a === $b: ', var_export($a === $b, true), "\n";

try {
    $a->gia = 1;
} catch (Error $e) {
    echo 'Lỗi sửa readonly: ', $e->getMessage(), "\n";
}