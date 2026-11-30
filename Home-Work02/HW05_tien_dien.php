<?php

declare(strict_types=1);

const BAC_DIEN = [
    ['gioiHan' => 50, 'donGia' => 1984],
    ['gioiHan' => 100, 'donGia' => 2050],
    ['gioiHan' => 200, 'donGia' => 2380],
    ['gioiHan' => 300, 'donGia' => 2998],
    ['gioiHan' => 400, 'donGia' => 3350],
    ['gioiHan' => PHP_INT_MAX, 'donGia' => 3460],
];

function tinhTienDien(int $soKwh): int
{
    if ($soKwh <= 0) {
        return 0;
    }

    $tongTien = 0;
    $mocTruoc = 0;

    foreach (BAC_DIEN as $bac) {
        $dungLuongBac = $bac['gioiHan'] - $mocTruoc;
        $kwhTrongBac = min($soKwh - $mocTruoc, $dungLuongBac);
        $tongTien += $kwhTrongBac * $bac['donGia'];
        $mocTruoc = $bac['gioiHan'];

        if ($soKwh <= $bac['gioiHan']) {
            break;
        }
    }

    return $tongTien;
}

function tinhTongThanhToan(int $soKwh): int
{
    return (int) round(tinhTienDien($soKwh) * 1.08);
}

foreach ([30, 120, 250, 520] as $kwh) {
    $truocThue = number_format(tinhTienDien($kwh), 0, ',', '.');
    $sauThue = number_format(tinhTongThanhToan($kwh), 0, ',', '.');
    echo "{$kwh} kWh: trước thuế {$truocThue} đ, thanh toán {$sauThue} đ\n";
}