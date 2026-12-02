<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/ham.php';

echo boDauTiengViet('Đặng Quốc Huy'), "<br>\n";
echo taoSlug('PHP Laravel Web FullStack Developer'), "<br>\n";
echo chuanHoaHoTen('   nguyễn   văn   AN  '), "<br>\n";
echo vietTatHoTen('Nguyễn Văn An'), "<br>\n";
echo cheEmail('an.nguyen@example.com'), "<br>\n";
echo cheEmail(null), "<br>\n";
echo var_export(laSoDienThoaiVN('0912345678'), true), "<br>\n";
echo var_export(laEmailHopLe('an@'), true), "<br>\n";   