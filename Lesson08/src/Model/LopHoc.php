<?php

declare(strict_types=1);

namespace App\Model;

use InvalidArgumentException;
use LengthException;

final class LopHoc
{
    private DanhSachHocVien $dsHocVien;
    
    public function __construct(
        public readonly string $ma,
        private readonly int $siSoToiDa = 25,
    ){
        $this -> dsHocVien = new DanhSachHocVien();
    }

    public function themHocVien(HocVien $hv): void
    {
        if (!$this->conCho()) {
            throw new LengthException("Lớp {$this->ma} đã đủ {$this->siSoToiDa} học viên.");
        }

        if ($this->dsHocVien->tim($hv->id) !== null) {
            throw new InvalidArgumentException("Học viên {$hv->maHocVien()} đã có trong lớp {$this->ma}.");
        }
        $this->dsHocVien->them($hv);
    }

    public function siSo(): int 
    {
        return count ($this -> dsHocVien);
    }

    public function conCho(): bool
    {
        return $this->siSo() < $this->siSoToiDa;
    }

    public function hocVien(): DanhSachHocVien
    {
        return clone $this->dsHocVien;
    }

    public function danhSach(): array
    {
        return $this->dsHocVien->toArray();
    }

    public function diemTrungBinh(): float
    {
        return $this->siSo() === 0 ? 0.0 : array_sum(array_map(fn(HocVien $hv): float => $hv->tongKet(), $this->danhSach())) / $this->siSo();
    }

    public function diemCaoNhat(): float
    {
        return $this->siSo() === 0 ? 0.0 : max(array_map(fn(HocVien $hv): float => $hv->tongKet(), $this->danhSach()));
    }

    public function soDat(): int
    {
        return count(array_filter($this->danhSach(), fn(HocVien $hv): bool => $hv->daDat()));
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
        foreach ($this->danhSach() as $hv) {
            $kq[$hv->xepLoai()->value]++;
        }
        return $kq;
    }

    public function xepHangDau(int $soLuong = 3): array
    {
        $ds = $this->danhSach();
        usort($ds, fn(HocVien $a, HocVien $b): int => $b->tongKet() <=> $a->tongKet());
        return array_slice($ds, 0, $soLuong);
    }
}