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

function themKhoaHoc(string $ma, string $ten, int $soGio, int $hocPhi): string
{
    $pdo = ketNoiPdo();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO khoa_hoc (ma, ten, so_gio, hoc_phi) VALUES (:ma, :ten, :so_gio, :hoc_phi)'
        );
        $stmt->execute([
            ':ma' => $ma,
            ':ten' => $ten,
            ':so_gio' => $soGio,
            ':hoc_phi' => $hocPhi,
        ]);
        return "Thêm {$ma} thành công.";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return "Lỗi: Mã khóa học {$ma} đã tồn tại.";
        }
        throw $e;
    }
}

function suaHocPhi(string $ma, int $hocPhiMoi): bool
{
    $pdo = ketNoiPdo();
    $stmt = $pdo->prepare('UPDATE khoa_hoc SET hoc_phi = :hoc_phi WHERE ma = :ma');
    $stmt->execute([
        ':hoc_phi' => $hocPhiMoi,
        ':ma' => $ma,
    ]);
    return $stmt->rowCount() > 0;
}

function xoaKhoaHoc(string $ma): string
{
    $pdo = ketNoiPdo();
    try {
        $stmt = $pdo->prepare('DELETE FROM khoa_hoc WHERE ma = :ma');
        $stmt->execute([':ma' => $ma]);
        if ($stmt->rowCount() === 0) {
            return "Khóa học {$ma} không tồn tại.";
        }
        return "Xóa {$ma} thành công.";
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return "Từ chối xóa {$ma}: khóa học đang có lớp.";
        }
        throw $e;
    }
}

try {
    echo '1. ' . themKhoaHoc('TEST', 'Khóa học thử nghiệm', 30, 1_000_000) . "\n";
    echo '2. Thêm trùng: ' . themKhoaHoc('TEST', 'Khóa học trùng', 30, 1_000_000) . "\n";
    echo '3. Sửa học phí lần 1: ' . (suaHocPhi('TEST', 1_500_000) ? 'true' : 'false') . "\n";
    echo '4. Sửa học phí lần 2 (cùng giá trị): ' . (suaHocPhi('TEST', 1_500_000) ? 'true' : 'false') . "\n";
    echo '5. Xóa PLFD: ' . xoaKhoaHoc('PLFD') . "\n";
    echo '6. Xóa TEST lần 1: ' . xoaKhoaHoc('TEST') . "\n";
    echo '7. Xóa TEST lần 2: ' . xoaKhoaHoc('TEST') . "\n";
} finally {
    ketNoiPdo()->prepare('DELETE FROM khoa_hoc WHERE ma = :ma')->execute([':ma' => 'TEST']);
}