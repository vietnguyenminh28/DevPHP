<?php

declare(strict_types=1);

namespace App\Model;

use App\Exception\KhongTimThayException;

class DuLieuMau
{
    public static function khoaHoc(): array
    {
        return array_map(KhoaHoc::tuMang(...), layDanhSachKhoaHoc());
    }

    /** Tìm khóa học theo mã; không có thì ném KhongTimThayException (HTTP 404). */
    public static function khoaHocTheoMa(string $ma): KhoaHoc
    {
        foreach (self::khoaHoc() as $kh) {
            if (strcasecmp($kh->ma, $ma) === 0) {
                return $kh;
            }
        }
        throw KhongTimThayException::theoMa('khóa học', $ma);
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

    /** @return list<GiangVien> dữ liệu mẫu giảng viên (chưa lưu trong kho JSON) */
    public static function giangVien(): array
    {
        return array_map(GiangVien::tuMang(...), [
            ['id' => 1, 'hoTen' => 'Lê Minh Quân', 'email' => 'quan.le@example.com', 'namSinh' => 1985, 'chuyenMon' => 'PHP, Laravel', 'luongGio' => 350_000, 'soGioDay' => 120],
            ['id' => 2, 'hoTen' => 'Phan Thảo Vy', 'email' => 'vy.phan@example.com', 'namSinh' => 1990, 'chuyenMon' => 'HTML, CSS, JavaScript', 'luongGio' => 300_000, 'soGioDay' => 90],
            ['id' => 3, 'hoTen' => 'Đinh Công Sơn', 'email' => null, 'namSinh' => 1988, 'chuyenMon' => 'MySQL', 'luongGio' => 320_000, 'soGioDay' => 60],
        ]);
    }

    /**
     * Danh bạ chung: học viên và giảng viên cùng nằm trong một mảng kiểu NguoiDung (đa hình).
     *
     * @return list<NguoiDung>
     */
    public static function nguoiDung(): array
    {
        return [...self::giangVien(), ...self::hocVien()];
    }
}