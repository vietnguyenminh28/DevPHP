<?php

declare(strict_types=1);

final class LopHoc
{
    private array $dsHocVien = [];

    public function __construct(
        public readonly string $ma,
        private readonly int $siSoToiDa = 25,
    ) {
    }

    public function themHocVien(HocVien $hv): void
    {
        if (!$this->conCho()) {
            throw new LengthException("Lớp {$this->ma} đã đủ {$this->siSoToiDa} học viên.");
        }
        foreach ($this->dsHocVien as $da) {
            if ($da->id === $hv->id) {
                throw new InvalidArgumentException("Học viên {$hv->maHocVien()} đã có trong lớp {$this->ma}.");
            }
        }
        $this->dsHocVien[] = $hv;
    }

    public function siSo(): int
    {
        return count($this->dsHocVien);
    }

    public function conCho(): bool
    {
        return $this->siSo() < $this->siSoToiDa;
    }

    public function danhSach(): array
    {
        return $this->dsHocVien;
    }

    public function diemTrungBinh(): float
    {
        return $this->siSo() === 0 ? 0.0 : array_sum(array_map(fn(HocVien $hv): float => $hv->tongKet(), $this->dsHocVien)) / $this->siSo();
    }

    public function diemCaoNhat(): float
    {
        return $this->siSo() === 0 ? 0.0 : max(array_map(fn(HocVien $hv): float => $hv->tongKet(), $this->dsHocVien));
    }

    public function soDat(): int
    {
        return count(array_filter($this->dsHocVien, fn(HocVien $hv): bool => $hv->daDat()));
    }

    public function tyLeDat(): float
    {
        return $this->siSo() === 0 ? 0.0 : $this->soDat() / $this->siSo() * 100;
    }

    public function thongKeXepLoai(): array
    {
        $kq = [];
        foreach (XepLoai::cases() as $loai) {
            $kq[$loai->value] = 0;
        }
        foreach ($this->dsHocVien as $hv) {
            $kq[$hv->xepLoai()->value]++;
        }
        return $kq;
    }

    public function xepHangDau(int $soLuong = 3): array
    {
        $ds = $this->dsHocVien;
        usort($ds, fn(HocVien $a, HocVien $b): int => $b->tongKet() <=> $a->tongKet());
        return array_slice($ds, 0, $soLuong);
    }
}