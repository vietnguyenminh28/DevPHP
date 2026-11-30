<?php

declare(strict_types=1);

function laSoNguyenTo(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

$dsNguyenTo = [];
for ($n = 2; $n <= 50; $n++) {
    if (laSoNguyenTo($n)) {
        $dsNguyenTo[] = $n;
    }
}

echo implode(' ', $dsNguyenTo) . "\n";
echo 'Có ' . count($dsNguyenTo) . ' số, tổng ' . array_sum($dsNguyenTo) . "\n";