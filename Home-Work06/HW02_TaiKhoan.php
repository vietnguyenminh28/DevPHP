<?php

declare(strict_types=1);

class TaiKhoan
{
    private float $soDu;
    private array $lichSu = [];

    public function __construct(float $soDuBanDau = 0)
    {
        if ($soDuBanDau < 0) {
            throw new InvalidArgumentException('Số dư ban đầu không được âm.');
        }
        $this->soDu = $soDuBanDau;
    }

    public function nap(float $soTien): void
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền nạp phải lớn hơn 0.');
        }
        $this->soDu += $soTien;
        $this->lichSu[] = "Nạp {$soTien} -> Số dư: {$this->soDu}";
    }

    public function rut(float $soTien): void
    {
        if ($soTien <= 0) {
            throw new InvalidArgumentException('Số tiền rút phải lớn hơn 0.');
        }
        if ($soTien > $this->soDu) {
            throw new InvalidArgumentException('Số dư không đủ để rút.');
        }
        $this->soDu -= $soTien;
        $this->lichSu[] = "Rút {$soTien} -> Số dư: {$this->soDu}";
    }

    public function soDu(): float
    {
        return $this->soDu;
    }

    public function lichSu(): array
    {
        return $this->lichSu;
    }
}

$tk = new TaiKhoan(100);
$tk->nap(50);
$tk->rut(30);
echo 'Số dư hiện tại: ', $tk->soDu(), "\n";

try {
    $tk->rut(500);
} catch (InvalidArgumentException $e) {
    echo 'Lỗi rút tiền: ', $e->getMessage(), "\n";
}

try {
    $tk->nap(0);
} catch (InvalidArgumentException $e) {
    echo 'Lỗi nạp tiền: ', $e->getMessage(), "\n";
}

echo 'Lịch sử giao dịch (', count($tk->lichSu()), " dòng):\n";
foreach ($tk->lichSu() as $dong) {
    echo '- ', $dong, "\n";
}