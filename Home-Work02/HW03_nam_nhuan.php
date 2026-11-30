<?php

declare(strict_types=1);

function laNamNhuan(int $nam): bool
{
    return ($nam % 400 === 0) || ($nam % 4 === 0 && $nam % 100 !== 0);
}

function soNgayTrongThang(int $thang, int $nam): int
{
    return match ($thang) {
        1, 3, 5, 7, 8, 10, 12 => 31,
        4, 6, 9, 11 => 30,
        2 => laNamNhuan($nam) ? 29 : 28,
        default => throw new InvalidArgumentException("Tháng không hợp lệ: {$thang}"),
    };
}

function soNgayTrongNam(int $nam): int
{
    $tongNgay = 0;
    for ($thang = 1; $thang <= 12; $thang++) {
        $tongNgay += soNgayTrongThang($thang, $nam);
    }
    return $tongNgay;
}

foreach ([1900, 2000, 2026, 2028] as $nam) {
    $trangThai = laNamNhuan($nam) ? 'nhuận' : 'không nhuận';
    $soNgay = soNgayTrongNam($nam);
    echo "{$nam}: {$trangThai}, {$soNgay} ngày\n";
}

echo 'Tháng 2/2028 có ' . soNgayTrongThang(2, 2028) . " ngày\n";