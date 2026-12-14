<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

function inDanhBa(NguoiDung ...$ds): void
{
    foreach ($ds as $nd) {
        echo sprintf('%s | %s | %s', $nd->maDinhDanh(), $nd->vaiTro(), $nd->hoTen), PHP_EOL;
    }
}

$an = new HocVien(1, 'Nguyễn Văn An', null, 2006, 'PLFD-K07', 78, 85.5);
$quan = new GiangVien(1, 'Lê Minh Quân', null, 1985, 'PHP, Laravel', 350_000, 120);

echo $an->gioiThieu(), PHP_EOL;
echo $quan->gioiThieu(), PHP_EOL;
echo 'Thù lao: ', $quan->thuLao(), PHP_EOL;
var_dump($an instanceof NguoiDung, $quan instanceof HocVien);

echo "\n--- Thử lớp trừu tượng & __toString() ---\n";
try {
    new NguoiDung(9, 'X', null, 2000);
} catch (Error $e) {
    echo get_class($e), ': ', $e->getMessage(), PHP_EOL;
}

echo $an, PHP_EOL;
echo "Chào {$quan}", PHP_EOL;

echo "\n--- Đa hình inDanhBa() ---\n";
inDanhBa($an, $quan);

echo "\n--- Thử Trait CoDauThoiGian (Lab 4) ---\n";
echo 'Tạo lúc: ', $an->taoLuc()?->format('H:i:s'), PHP_EOL;
echo 'Đã sửa trước khi cập nhật: ', var_export($an->daSuaSauKhiTao(), true), PHP_EOL;
sleep(1);
$an->capNhatDiem(80, 80);
echo 'Cập nhật lúc: ', $an->capNhatLuc()?->format('H:i:s'), PHP_EOL;
echo 'Đã sửa sau khi cập nhật: ', var_export($an->daSuaSauKhiTao(), true), PHP_EOL;
var_dump($an instanceof CoDauThoiGian);

$lopPlfd = DuLieuMau::lopHoc('PLFD-K07');
echo 'Sĩ số PLFD-K07 (count($lop->hocVien())): ', count($lopPlfd->hocVien()), PHP_EOL;
