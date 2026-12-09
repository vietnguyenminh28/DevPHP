<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/du-lieu.php';
require_once __DIR__ . '/../includes/kho-json.php';

class DuLieuMau
{
    public static function khoaHoc(): array
    {
        return array_map(KhoaHoc::tuMang(...), layDanhSachKhoaHoc());
    }

    public static function hocVien(): array
    {
        return array_map(HocVien::tuMang(...), layTatCaHocVien());
    }

    public static function lopHoc(string $maLop): LopHoc
    {
        $lop = new LopHoc($maLop);
        foreach (self::hocVien() as $hv) {
            if ($hv->lop === $maLop) {
                $lop->themHocVien($hv);
            }
        }
        return $lop;
    }

    public static function dsMaLop(): array
    {
        $ma = array_values(array_unique(array_map(fn(HocVien $hv): string => $hv->lop, self::hocVien())));
        sort($ma);
        return $ma;
    }
}