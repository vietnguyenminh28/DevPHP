<?php

declare(strict_types=1);

if (file_exists(__DIR__ . '/includes/ham.php')) {
    require_once __DIR__ . '/includes/ham.php';
} else {
    function tinhTongPhaiDong(int $hocPhiGoc, bool $dangKySom): int
    {
        $tienGiam = $dangKySom ? (int) round($hocPhiGoc * 0.10) : 0;
        return $hocPhiGoc - $tienGiam + 200_000;
    }

    function dinhDangTien(int|float $soTien): string
    {
        return number_format($soTien, 0, ',', '.') . ' đ';
    }
}

function lapLichTraGop(
    int $tongTien,
    float $tyLeTraTruoc,
    int $soThang,
    DateTimeImmutable $ngayDauTien
): array {
    $traTruoc = (int) round($tongTien * $tyLeTraTruoc);
    $conLai = $tongTien - $traTruoc;
    $mucMoiKy = (int) (floor(($conLai / $soThang) / 1000) * 1000);

    $cacKy = [];
    $daChia = 0;

    for ($i = 1; $i <= $soThang; $i++) {
        $soTienKy = ($i < $soThang) ? $mucMoiKy : ($conLai - $daChia);
        $daChia += $soTienKy;
        $ngayDong = $ngayDauTien->modify('+' . ($i - 1) . ' months');

        $cacKy[] = [
            'ky' => $i,
            'ngayDong' => $ngayDong->format('d/m/Y'),
            'soTien' => $soTienKy,
        ];
    }

    return [
        'tongTien' => $tongTien,
        'traTruoc' => $traTruoc,
        'cacKy' => $cacKy,
    ];
}

$tongTien = tinhTongPhaiDong(12_500_000, true);
$lich = lapLichTraGop($tongTien, 0.4, 4, new DateTimeImmutable('2027-01-05'));

echo 'Tổng phải đóng: ' . dinhDangTien($lich['tongTien']) . "\n";
echo 'Trả trước (40%): ' . dinhDangTien($lich['traTruoc']) . "\n";

foreach ($lich['cacKy'] as $item) {
    echo "Kỳ {$item['ky']} ({$item['ngayDong']}): " . dinhDangTien($item['soTien']) . "\n";
}

$tongCacKhoan = $lich['traTruoc'] + array_sum(array_column($lich['cacKy'], 'soTien'));
echo ($tongCacKhoan === $tongTien) ? "Tổng các kỳ khớp.\n" : "Tổng các kỳ lệch.\n";