<?php

declare(strict_types=1);

const DB_DSN = 'mysql:host=127.0.0.1;dbname=qltt;charset=utf8mb4';
const DB_USER = 'root';
const DB_PASS = '123456';

try {
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException) {
    fwrite(STDERR, "Không thể kết nối cơ sở dữ liệu.\n");
    exit(1);
}

$sql = 'SELECT lop_ma, COUNT(*) AS si_so, AVG((thuc_hanh + qua_trinh) / 2) AS diem_tb
        FROM hoc_vien
        GROUP BY lop_ma
        ORDER BY lop_ma ASC';

$dsLop = $pdo->query($sql)->fetchAll();

printf("%-12s | %-8s | %s\n", 'Ma lop', 'Si so', 'Diem TB');
printf("%s\n", str_repeat('-', 36));

$tongHocVien = 0;
foreach ($dsLop as $dong) {
    $siSo = (int) $dong['si_so'];
    $tongHocVien += $siSo;
    $diemTb = number_format((float) $dong['diem_tb'], 2, ',', '.');
    printf("%-12s | %8d | %s\n", $dong['lop_ma'], $siSo, $diemTb);
}

printf("%s\n", str_repeat('-', 36));
printf("Tổng số học viên: %d\n", $tongHocVien);