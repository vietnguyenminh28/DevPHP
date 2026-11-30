<?php

declare(strict_types=1);

for ($i = 1; $i <= 10; $i++) {
    $tich = 7 * $i;
    echo "7 x {$i} = {$tich}\n";
}

$tong = 0;
for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 === 0 || $i % 5 === 0) {
        $tong += $i;
    }
}

echo "Tổng: {$tong}\n";