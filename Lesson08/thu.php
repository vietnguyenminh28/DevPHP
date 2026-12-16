<?php

declare(strict_types=1);

use App\Log\MemoryLogger;
use App\Log\MucLog;
use App\Mail\FakeMailer;
use App\Mail\ThuDienTu;
use App\Service\ThongBaoDangKy;

require_once __DIR__ . '/src/bootstrap.php';

// 1. Gửi thành công -> có đúng một thư với đúng tiêu đề và không có lỗi log
$mailer = new FakeMailer();
$logger = new MemoryLogger();
$dichVu = new ThongBaoDangKy($mailer, $logger);

$ketQua = $dichVu->guiXacNhan('Nguyễn Văn An', 'an.nv@example.com', 'PLFD-K07');
assert($ketQua === true);
assert(count($mailer->daGui()) === 1);
assert($mailer->daGui()[0]->nguoiNhan === 'an.nv@example.com');
assert($mailer->daGui()[0]->tieuDe === 'Xác nhận đăng ký lớp PLFD-K07');
assert($logger->cacDong() === []);

// 2. FakeMailer(luonThatBai: true) -> trả false và log một dòng ERROR
$mailerLoi = new FakeMailer(luonThatBai: true);
$loggerLoi = new MemoryLogger();
$dichVuLoi = new ThongBaoDangKy($mailerLoi, $loggerLoi);

$ketQuaLoi = $dichVuLoi->guiXacNhan('Trần Thị Bình', 'binh.tt@example.com', 'PLFD-K07');
assert($ketQuaLoi === false);
assert($mailerLoi->daGui() === []);
assert(count($loggerLoi->cacDong()) === 1);
assert($loggerLoi->cacDong()[0]['muc'] === MucLog::Loi);

// 3. Email rỗng -> không gửi, trả false, không log lỗi
$mailerRong = new FakeMailer();
$loggerRong = new MemoryLogger();
$dichVuRong = new ThongBaoDangKy($mailerRong, $loggerRong);

$ketQuaRong = $dichVuRong->guiXacNhan('Lê Hoàng Cường', '', 'PLFD-K07');
assert($ketQuaRong === false);
assert($mailerRong->daGui() === []);
assert($loggerRong->cacDong() === []);

// 4. ThuDienTu từ chối email sai định dạng và tiêu đề rỗng
$batEmailSai = false;
try {
    new ThuDienTu('email-khong-hop-le', 'Ai đó', 'Tiêu đề', 'Nội dung');
} catch (InvalidArgumentException) {
    $batEmailSai = true;
}
assert($batEmailSai === true);

$batTieuDeRong = false;
try {
    new ThuDienTu('vietnguyenminh28@gmail.com', 'Ai đó', '   ', 'Nội dung');
} catch (InvalidArgumentException) {
    $batTieuDeRong = true;
}
assert($batTieuDeRong === true);

echo "Tat ca cac assert trong thu.php deu dat!\n";
