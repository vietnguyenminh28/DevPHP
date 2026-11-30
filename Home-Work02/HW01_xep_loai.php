<?php

declare(strict_types=1);

function xepLoaiIf(float $diem): string
{
    if ($diem >= 85) {
        return 'Giỏi';
    } elseif ($diem >= 70) {
        return 'Khá';
    } elseif ($diem >= 60) {
        return 'Trung bình';
    } else {
        return 'Chưa đạt';
    }
}

function xepLoaiMatch(float $diem): string
{
    return match (true) {
        $diem >= 85 => 'Giỏi',
        $diem >= 70 => 'Khá',
        $diem >= 60 => 'Trung bình',
        default => 'Chưa đạt',
    };
}

$danhSachDiem = [92, 78.5, 64, 59.9, 30];

$ketQuaIf = array_map('xepLoaiIf', $danhSachDiem);
$ketQuaMatch = array_map('xepLoaiMatch', $danhSachDiem);

echo 'If: ' . implode(', ', $ketQuaIf) . "\n";
echo 'Match: ' . implode(', ', $ketQuaMatch) . "\n";