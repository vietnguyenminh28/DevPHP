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

function chuyenLopCoKiemTra(int $idHocVien, string $lopMoi): void
{
    $pdo = ketNoiPdo();
    $pdo->beginTransaction();

    try {
        $stmtHv = $pdo->prepare('SELECT id, lop_ma FROM hoc_vien WHERE id = :id FOR UPDATE');
        $stmtHv->execute([':id' => $idHocVien]);
        $hv = $stmtHv->fetch();
        if ($hv === false) {
            throw new RuntimeException("Học viên #{$idHocVien} không tồn tại.");
        }
        if ($hv['lop_ma'] === $lopMoi) {
            throw new RuntimeException("Học viên #{$idHocVien} đã thuộc lớp {$lopMoi}.");
        }

        $stmtLop = $pdo->prepare('SELECT ma, si_so_toi_da FROM lop_hoc WHERE ma = :ma FOR UPDATE');
        $stmtLop->execute([':ma' => $lopMoi]);
        $lop = $stmtLop->fetch();
        if ($lop === false) {
            throw new RuntimeException("Lớp {$lopMoi} không tồn tại.");
        }

        $stmtDem = $pdo->prepare('SELECT COUNT(*) FROM hoc_vien WHERE lop_ma = :lop');
        $stmtDem->execute([':lop' => $lopMoi]);
        $siSoHienTai = (int) $stmtDem->fetchColumn();

        if ($siSoHienTai >= (int) $lop['si_so_toi_da']) {
            throw new RuntimeException("Lớp {$lopMoi} đã đủ sĩ số tối đa ({$lop['si_so_toi_da']}).");
        }

        $stmtSua = $pdo->prepare('UPDATE hoc_vien SET lop_ma = :lop_moi WHERE id = :id');
        $stmtSua->execute([':lop_moi' => $lopMoi, ':id' => $idHocVien]);

        $stmtNhatKy = $pdo->prepare(
            'INSERT INTO nhat_ky (hanh_dong, noi_dung) VALUES (:hanh_dong, :noi_dung)'
        );
        $stmtNhatKy->execute([
            ':hanh_dong' => 'chuyen_lop',
            ':noi_dung' => "Chuyển học viên #{$idHocVien} từ {$hv['lop_ma']} sang {$lopMoi}",
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw new RuntimeException($e->getMessage(), 0, $e);
    }
}

$pdo = ketNoiPdo();
$lopThu = 'TEST-L1';
$lopCuHv1 = (string) $pdo->query('SELECT lop_ma FROM hoc_vien WHERE id = 1')->fetchColumn();
$nhatKyTruoc = (int) $pdo->query('SELECT COUNT(*) FROM nhat_ky')->fetchColumn();

try {
    $pdo->prepare('INSERT INTO lop_hoc (ma, khoa_hoc_ma, si_so_toi_da) VALUES (:ma, :kh, 1)')
        ->execute([':ma' => $lopThu, ':kh' => 'PLFD']);

    foreach ([[1, $lopThu], [2, $lopThu], [3, 'KHONG-TON-TAI']] as [$idHv, $lopDich]) {
        try {
            chuyenLopCoKiemTra($idHv, $lopDich);
            echo "Chuyển HV #{$idHv} sang {$lopDich}: Thành công.\n";
        } catch (RuntimeException $e) {
            echo "Chuyển HV #{$idHv} sang {$lopDich}: Từ chối ({$e->getMessage()})\n";
        }
    }

    $nhatKySau = (int) $pdo->query('SELECT COUNT(*) FROM nhat_ky')->fetchColumn();
    echo 'Số dòng nhật ký phát sinh: ' . ($nhatKySau - $nhatKyTruoc) . "\n";
} finally {
    $pdo->prepare('UPDATE hoc_vien SET lop_ma = :lop WHERE id = 1')->execute([':lop' => $lopCuHv1]);
    $pdo->prepare('DELETE FROM nhat_ky WHERE noi_dung LIKE :mau')->execute([':mau' => "%{$lopThu}%"]);
    $pdo->prepare('DELETE FROM lop_hoc WHERE ma = :ma')->execute([':ma' => $lopThu]);
}