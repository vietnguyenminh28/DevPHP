<?php

declare(strict_types=1);

const FILE_NHAT_KY = __DIR__ . '/nhat-ky.json';

function docNhatKy(string $duongDan = FILE_NHAT_KY): array
{
    if (!is_file($duongDan)) {
        return [];
    }
    $noiDung = file_get_contents($duongDan);
    if ($noiDung === false) {
        return [];
    }
    $duLieu = json_decode($noiDung, true);
    return is_array($duLieu) ? $duLieu : [];
}

function ghiNhatKy(string $mucDo, string $noiDung, string $duongDan = FILE_NHAT_KY): bool
{
    if (!in_array($mucDo, ['info', 'warning', 'error'], true)) {
        return false;
    }

    $ds = docNhatKy($duongDan);
    $ds[] = [
        'thoiGian' => date('Y-m-d H:i:s'),
        'mucDo' => $mucDo,
        'noiDung' => $noiDung,
    ];

    $json = json_encode($ds, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    return file_put_contents($duongDan, $json . "\n", LOCK_EX) !== false;
}

if (is_file(FILE_NHAT_KY)) {
    unlink(FILE_NHAT_KY);
}

ghiNhatKy('info', 'Khởi động hệ thống quản lý đào tạo');
ghiNhatKy('warning', 'Dung lượng thư mục uploads sắp đạt ngưỡng 80%');
ghiNhatKy('error', 'Không thể kết nối máy chủ gửi email thông báo');
ghiNhatKy('info', 'Quản trị viên admin đăng nhập thành công');
ghiNhatKy('error', 'Tệp tin tải lên sai định dạng ảnh cho phép');

$dsNhatKy = docNhatKy();
$thongKe = array_count_values(array_column($dsNhatKy, 'mucDo'));
ksort($thongKe);

echo 'Tổng: ' . count($dsNhatKy) . " dòng\n";
foreach ($thongKe as $muc => $soLuong) {
    echo "- {$muc}: {$soLuong}\n";
}

echo "\nDanh sách dòng error:\n";
foreach ($dsNhatKy as $dong) {
    if (($dong['mucDo'] ?? '') === 'error') {
        echo "[{$dong['thoiGian']}] {$dong['noiDung']}\n";
    }
}

$noiDungTho = file_get_contents(FILE_NHAT_KY);
$kiemTraHopLe = $noiDungTho !== false && json_validate($noiDungTho);
echo "\nKiểm tra file JSON: " . ($kiemTraHopLe ? 'Hợp lệ' : 'Không hợp lệ') . "\n";