<?php

declare(strict_types=1);

const THU_MUC_DATA = __DIR__ . '/../data/';

/**
 * Đọc file JSON trong thư mục data, trả về mảng; file chưa có hoặc hỏng thì trả về mảng rỗng.
 *
 * @return array<int|string, mixed>
 */
function docJson(string $tenFile): array
{
    $duongDan = THU_MUC_DATA . $tenFile;
    if (!is_file($duongDan)) {
        return [];
    }
    $noiDung = file_get_contents($duongDan);
    if ($noiDung === false) {
        return [];
    }
    $dl = json_decode($noiDung, true);
    return is_array($dl) ? $dl : [];
}

/**
 * Ghi mảng ra file JSON (khóa file khi ghi để tránh hai yêu cầu ghi chồng nhau).
 *
 * @param array<int|string, mixed> $duLieu
 */
function ghiJson(string $tenFile, array $duLieu): bool
{
    $json = json_encode($duLieu, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    return file_put_contents(THU_MUC_DATA . $tenFile, $json . "\n", LOCK_EX) !== false;
}

/**
 * Danh sách học viên gồm dữ liệu mẫu và học viên đăng ký mới (lưu trong data/hoc-vien-moi.json).
 *
 * @return array<int, array<string, mixed>>
 */
function layTatCaHocVien(): array
{
    return array_merge(layDanhSachHocVien(), docJson('hoc-vien-moi.json'));
}