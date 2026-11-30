<?php

declare(strict_types=1);

function layDanhSachKhoaHoc(): array
{
    return [
        ['ma' => 'PLFD', 'ten' => 'PHP Laravel Web FullStack Developer', 'soGio' => 376, 'hocPhi' => 12_500_000],
        ['ma' => 'FEND', 'ten' => 'Thiết kế giao diện web (FrontEnd)', 'soGio' => 120, 'hocPhi' => 4_500_000],
        ['ma' => 'PHPOOP', 'ten' => 'Lập trình PHP và OOP', 'soGio' => 90, 'hocPhi' => 3_200_000],
        ['ma' => 'MYSQL', 'ten' => 'Cơ sở dữ liệu MySQL', 'soGio' => 60, 'hocPhi' => 2_000_000],
    ];
}

function layDanhSachHocVien(): array
{
    return [
        ['id' => 1, 'hoTen' => 'Nguyễn Văn An', 'lop' => 'PLFD-K07', 'email' => 'an.nv@example.com', 'thucHanh' => 78, 'quaTrinh' => 85.5],
        ['id' => 2, 'hoTen' => 'Trần Thị Bình', 'lop' => 'PLFD-K07', 'email' => 'binh.tt@example.com', 'thucHanh' => 90, 'quaTrinh' => 88],
        ['id' => 3, 'hoTen' => 'Lê Hoàng Cường', 'lop' => 'PLFD-K07', 'email' => null, 'thucHanh' => 55, 'quaTrinh' => 62],
        ['id' => 4, 'hoTen' => 'Phạm Minh Dũng', 'lop' => 'PLFD-K07', 'email' => 'dung.pm@example.com', 'thucHanh' => 70, 'quaTrinh' => 70],
        ['id' => 5, 'hoTen' => 'Võ Thu Hà', 'lop' => 'PLFD-K07', 'email' => 'ha.vt@example.com', 'thucHanh' => 82, 'quaTrinh' => 80],
        ['id' => 6, 'hoTen' => 'Đặng Quốc Huy', 'lop' => 'FEND-K12', 'email' => null, 'thucHanh' => 45, 'quaTrinh' => 50],
        ['id' => 7, 'hoTen' => 'Bùi Ngọc Lan', 'lop' => 'FEND-K12', 'email' => 'lan.bn@example.com', 'thucHanh' => 88, 'quaTrinh' => 92],
        ['id' => 8, 'hoTen' => 'Hoàng Đức Minh', 'lop' => 'FEND-K12', 'email' => 'minh.hd@example.com', 'thucHanh' => 65, 'quaTrinh' => 68],
        ['id' => 9, 'hoTen' => 'Ngô Thanh Nga', 'lop' => 'MYSQL-K05', 'email' => 'nga.nt@example.com', 'thucHanh' => 74, 'quaTrinh' => 76],
        ['id' => 10, 'hoTen' => 'Hoàng Gia Khánh', 'lop' => 'MYSQL-K05', 'email' => 'khanh.hg@example.com', 'thucHanh' => 94, 'quaTrinh' => 92],
        ['id' => 11, 'hoTen' => 'Đỗ Mai Phương', 'lop' => 'MYSQL-K05', 'email' => null, 'thucHanh' => 91, 'quaTrinh' => 89],
        ['id' => 12, 'hoTen' => 'Trịnh Quang Vinh', 'lop' => 'MYSQL-K05', 'email' => 'vinh.tq@example.com', 'thucHanh' => 60, 'quaTrinh' => 64],
    ];
}