<?php

declare(strict_types=1);

abstract class Hinh
{
    abstract public function dienTich(): float;

    abstract public function chuVi(): float;

    abstract protected function tenMoTa(): string;

    final public function mota(): string
    {
        return sprintf(
            '%s: diện tích %s, chu vi %s',
            $this->tenMoTa(),
            number_format($this->dienTich(), 2, ',', '.'),
            number_format($this->chuVi(), 2, ',', '.'),
        );
    }
}

final class HinhTron extends Hinh
{
    public function __construct(
        public readonly float $banKinh,
    ) {
        if ($banKinh <= 0) {
            throw new InvalidArgumentException('Bán kính hình tròn phải lớn hơn 0.');
        }
    }

    protected function tenMoTa(): string
    {
        $r = rtrim(rtrim(number_format($this->banKinh, 2, ',', '.'), '0'), ',');
        return "Tròn bán kính {$r}";
    }

    public function dienTich(): float
    {
        return M_PI * $this->banKinh ** 2;
    }

    public function chuVi(): float
    {
        return 2 * M_PI * $this->banKinh;
    }
}

final class HinhChuNhat extends Hinh
{
    public function __construct(
        public readonly float $chieuDai,
        public readonly float $chieuRong,
    ) {
        if ($chieuDai <= 0 || $chieuRong <= 0) {
            throw new InvalidArgumentException('Các cạnh hình chữ nhật phải lớn hơn 0.');
        }
    }

    protected function tenMoTa(): string
    {
        $a = rtrim(rtrim(number_format($this->chieuDai, 2, ',', '.'), '0'), ',');
        $b = rtrim(rtrim(number_format($this->chieuRong, 2, ',', '.'), '0'), ',');
        return "Chữ nhật {$a}x{$b}";
    }

    public function dienTich(): float
    {
        return $this->chieuDai * $this->chieuRong;
    }

    public function chuVi(): float
    {
        return 2 * ($this->chieuDai + $this->chieuRong);
    }
}

final class TamGiac extends Hinh
{
    public function __construct(
        public readonly float $a,
        public readonly float $b,
        public readonly float $c,
    ) {
        if ($a <= 0 || $b <= 0 || $c <= 0) {
            throw new InvalidArgumentException('Các cạnh tam giác phải lớn hơn 0.');
        }
        if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
            throw new InvalidArgumentException('Ba cạnh không tạo thành tam giác hợp lệ.');
        }
    }

    protected function tenMoTa(): string
    {
        $a = rtrim(rtrim(number_format($this->a, 2, ',', '.'), '0'), ',');
        $b = rtrim(rtrim(number_format($this->b, 2, ',', '.'), '0'), ',');
        $c = rtrim(rtrim(number_format($this->c, 2, ',', '.'), '0'), ',');
        return "Tam giác {$a}-{$b}-{$c}";
    }

    public function chuVi(): float
    {
        return $this->a + $this->b + $this->c;
    }

    public function dienTich(): float
    {
        $p = $this->chuVi() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
}

$tamGiac = new TamGiac(3, 4, 5);
assert(abs($tamGiac->dienTich() - 6.0) < 1e-9, 'Tam giác 3-4-5 phải có diện tích 6.');

$khoiTaoTruuTuongBiLoi = false;
try {
    new Hinh();
} catch (Error) {
    $khoiTaoTruuTuongBiLoi = true;
}
assert($khoiTaoTruuTuongBiLoi, 'new Hinh() phải ném Error vì Hinh là lớp trừu tượng.');

/** @var list<Hinh> $dsHinh */
$dsHinh = [
    $tamGiac,
    new HinhChuNhat(3, 4),
    new HinhTron(2),
];

usort($dsHinh, fn(Hinh $x, Hinh $y): int => $y->dienTich() <=> $x->dienTich());

$tongDienTich = 0.0;
foreach ($dsHinh as $hinh) {
    echo $hinh->mota(), "\n";
    $tongDienTich += $hinh->dienTich();
}

echo 'Tổng diện tích: ', number_format($tongDienTich, 2, ',', '.'), "\n";
