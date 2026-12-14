<?php

declare(strict_types=1);

class HinhChuNhat
{
    public function __construct(
        public readonly float $chieuDai,
        public readonly float $chieuRong,
    ) {
        if ($chieuDai <= 0 || $chieuRong <= 0) {
            throw new InvalidArgumentException('Chiều dài và chiều rộng phải lớn hơn 0.');
        }
    }

    public function dienTich(): float
    {
        return $this->chieuDai * $this->chieuRong;
    }

    public function chuVi(): float
    {
        return 2 * ($this->chieuDai + $this->chieuRong);
    }

    public function laHinhVuong(): bool
    {
        return $this->chieuDai === $this->chieuRong;
    }
}

$hcn1 = new HinhChuNhat(8, 5);
echo 'Hình chữ nhật 8 x 5: diện tích ', $hcn1->dienTich(), ', chu vi ', $hcn1->chuVi(), ', hình vuông ', var_export($hcn1->laHinhVuong(), true), "\n";

$hcn2 = new HinhChuNhat(4, 4);
echo '4 x 4 là hình vuông ', var_export($hcn2->laHinhVuong(), true), "\n";

try {
    new HinhChuNhat(-3, 5);
} catch (InvalidArgumentException $e) {
    echo 'Lỗi: ', $e->getMessage(), "\n";
}