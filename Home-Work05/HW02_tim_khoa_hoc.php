<?php

declare(strict_types=1);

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

function timKhoaHoc(string $tuKhoa, ?int $hocPhiToiDa): array
{
    $pdo = ketNoiPdo();
    $tuKhoaAnToan = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $tuKhoa);

    $sql = "SELECT ma, ten, so_gio, hoc_phi
            FROM khoa_hoc
            WHERE ten LIKE :tu_khoa ESCAPE '!'";

    if ($hocPhiToiDa !== null) {
        $sql .= ' AND hoc_phi <= :hoc_phi_toi_da';
    }
    $sql .= ' ORDER BY hoc_phi ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':tu_khoa', '%' . $tuKhoaAnToan . '%', PDO::PARAM_STR);
    if ($hocPhiToiDa !== null) {
        $stmt->bindValue(':hoc_phi_toi_da', $hocPhiToiDa, PDO::PARAM_INT);
    }
    $stmt->execute();

    return $stmt->fetchAll();
}

assert(count(timKhoaHoc('php', null)) === 2);
assert(count(timKhoaHoc('php', 3_500_000)) === 1);
assert(count(timKhoaHoc("x' OR '1'='1", null)) === 0);

$tuKhoa = $argv[1] ?? 'php';
$hocPhiToiDa = (isset($argv[2]) && $argv[2] !== '') ? (int) $argv[2] : null;

$ketQua = timKhoaHoc($tuKhoa, $hocPhiToiDa);
echo 'Kết quả tìm kiếm (' . count($ketQua) . " khóa học):\n";
foreach ($ketQua as $kh) {
    $hocPhi = number_format((int) $kh['hoc_phi'], 0, ',', '.');
    echo "- {$kh['ma']}: {$kh['ten']} ({$hocPhi} đ)\n";
}