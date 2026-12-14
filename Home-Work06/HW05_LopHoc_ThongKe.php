<?php

declare(strict_types=1);

enum XepLoai: string
{
    case Gioi = 'Giỏi';
    case Kha = 'Khá';
    case TrungBinh = 'Trung bình';
    case ChuaDat = 'Chưa đạt';

    public static function tuDiem(float $diem): self
    {
        return match (true) {
            $diem >= 85 => self::Gioi,
            $diem >= 70 => self::Kha,
            $diem >= 60 => self::TrungBinh,
            default => self::ChuaDat,
        };
    }
}

class HocVien
{
    public function __construct(
        public readonly string $ten,
        public readonly float $diem,
    ) {
        if ($diem < 0 || $diem > 100) {
            throw new InvalidArgumentException('Điểm phải nằm trong khoảng từ 0 đến 100.');
        }
    }

    public function xepLoai(): XepLoai
    {
        return XepLoai::tuDiem($this->diem);
    }
}

final class LopHoc
{
    private array $dsHocVien = [];

    public function __construct(
        public readonly string $ma,
    ) {
    }

    public function them(HocVien ...$ds): void
    {
        foreach ($ds as $hv) {
            $this->dsHocVien[] = $hv;
        }
    }

    public function danhSach(): array
    {
        return $this->dsHocVien;
    }

    public function diemTrungBinh(): float
    {
        if ($this->dsHocVien === []) {
            return 0.0;
        }
        $tong = array_sum(array_map(fn(HocVien $hv): float => $hv->diem, $this->dsHocVien));
        return $tong / count($this->dsHocVien);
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

    public function topN(int $n): array
    {
        $ds = $this->dsHocVien;
        usort($ds, fn(HocVien $a, HocVien $b): int => $b->diem <=> $a->diem);
        return array_slice($ds, 0, $n);
    }
}

$lop = new LopHoc('PLFD-K07');
$lop->them(
    new HocVien('An', 81.75),
    new HocVien('Bình', 89),
    new HocVien('Cường', 58.5),
    new HocVien('Dũng', 70),
    new HocVien('Em', 92),
);

echo 'Điểm TB: ', number_format($lop->diemTrungBinh(), 2, ',', '.'), "\n";

$tk = $lop->thongKeXepLoai();
echo "Thống kê: Giỏi {$tk['Giỏi']}, Khá {$tk['Khá']}, Trung bình {$tk['Trung bình']}, Chưa đạt {$tk['Chưa đạt']}\n";

$top3 = array_map(fn(HocVien $hv): string => $hv->ten, $lop->topN(3));
echo 'Top 3: ', implode(', ', $top3), "\n";

$thuTuGoc = array_map(fn(HocVien $hv): string => $hv->ten, $lop->danhSach());
echo 'Thứ tự gốc vẫn giữ nguyên: ', implode(', ', $thuTuGoc), "\n";