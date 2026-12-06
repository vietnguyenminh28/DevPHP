<?php

declare(strict_types=1);

function thoatHtml(string $chuoi): string
{
    return htmlspecialchars($chuoi, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dungDanhSachBinhLuan(array $ds): string
{
    $html = "<ul>\n";
    foreach ($ds as $binhLuan) {
        $ten = thoatHtml((string) ($binhLuan['ten'] ?? ''));
        $noiDung = thoatHtml((string) ($binhLuan['noiDung'] ?? ''));
        $html .= "    <li><strong>{$ten}</strong>: {$noiDung}</li>\n";
    }
    $html .= "</ul>";

    return $html;
}

$dsBinhLuan = [
    ['ten' => 'Nguyễn Văn An', 'noiDung' => 'Bài học rất dễ hiểu & hữu ích!'],
    ['ten' => '<b>Quản trị giả</b>', 'noiDung' => 'Thử chèn <script>alert("XSS")</script> vào bình luận'],
    ['ten' => 'Khách "ẩn danh"', 'noiDung' => '<img src="x" onerror="alert(1)">'],
    ['ten' => 'Lê Thị Bình', 'noiDung' => 'Dấu < > " & đều phải được chuyển thành thực thể HTML'],
];

$ketQua = dungDanhSachBinhLuan($dsBinhLuan);

echo $ketQua . "\n\n";
echo 'Số thẻ <li>: ' . substr_count($ketQua, '<li>') . "\n";
echo 'Còn thẻ <script> chưa thoát: ' . (str_contains($ketQua, '<script>') ? 'CÓ' : 'KHÔNG') . "\n";
echo 'Còn thẻ <img chưa thoát: ' . (str_contains($ketQua, '<img') ? 'CÓ' : 'KHÔNG') . "\n";
echo 'Còn thẻ <b> giả mạo chưa thoát: ' . (str_contains($ketQua, '<b>') ? 'CÓ' : 'KHÔNG') . "\n";