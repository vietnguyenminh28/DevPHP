<?php

declare(strict_types=1);

const SO_DONG_MOI_TRANG = 4;

function ketNoiPdo(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=127.0.0.1;dbname=qltt;charset=utf8mb4', 'root', '123456', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException) {
            fwrite(STDERR, "Không thể kết nối cơ sở dữ liệu.\n");
            exit(1);
        }
    }
    return $pdo;
}

function demHocVien(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM hoc_vien')->fetchColumn();
}

function layHocVienPhanTrang(PDO $pdo, int $trang, int $soDong): array
{
    $viTri = ($trang - 1) * $soDong;
    $stmt = $pdo->prepare(
        'SELECT id, ho_ten, lop_ma, thuc_hanh, qua_trinh
         FROM hoc_vien
         ORDER BY id DESC
         LIMIT :gioi_han OFFSET :vi_tri'
    );
    $stmt->bindValue(':gioi_han', $soDong, PDO::PARAM_INT);
    $stmt->bindValue(':vi_tri', $viTri, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function dai_trang(int $trang, int $soTrang): string
{
    $cacPhan = [];
    if ($trang > 1) {
        $cacPhan[] = '«';
    }
    for ($i = 1; $i <= $soTrang; $i++) {
        $cacPhan[] = ($i === $trang) ? "[{$i}]" : (string) $i;
    }
    if ($trang < $soTrang) {
        $cacPhan[] = '»';
    }

    return implode(' ', $cacPhan);
}

assert(dai_trang(1, 3) === '[1] 2 3 »');
assert(dai_trang(2, 3) === '« 1 [2] 3 »');
assert(dai_trang(3, 3) === '« 1 2 [3]');
assert(dai_trang(1, 1) === '[1]');

$pdo = ketNoiPdo();
$tongHocVien = demHocVien($pdo);
$soTrang = max(1, (int) ceil($tongHocVien / SO_DONG_MOI_TRANG));

$trangNhap = (int) ($argv[1] ?? 1);
$trangHienTai = max(1, min($trangNhap, $soTrang));

$danhSach = layHocVienPhanTrang($pdo, $trangHienTai, SO_DONG_MOI_TRANG);

echo "{$tongHocVien} học viên, {$soTrang} trang\n";
foreach ($danhSach as $hv) {
    $tongKet = number_format(((float) $hv['thuc_hanh'] + (float) $hv['qua_trinh']) / 2, 2, ',', '.');
    echo "#{$hv['id']} | {$hv['ho_ten']} | {$hv['lop_ma']} | {$tongKet}\n";
}
echo 'Trang: ' . dai_trang($trangHienTai, $soTrang) . "\n";