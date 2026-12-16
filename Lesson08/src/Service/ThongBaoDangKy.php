<?php

declare(strict_types=1);

namespace App\Service;

use App\Contract\MailerInterface;
use App\Exception\GuiMailException;
use App\Log\LoggerInterface;
use App\Mail\ThuDienTu;

/** Gửi thư xác nhận khi học viên đăng ký thành công. */
final class ThongBaoDangKy
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function guiXacNhan(string $hoTen, string $email, string $lop): bool
    {
        if ($email === '') {
            return false; // email không bắt buộc ở form đăng ký
        }
        $noiDung = "Chào {$hoTen},\n\nTrung tâm đã nhận đăng ký của bạn vào lớp {$lop}.\nChúng tôi sẽ liên hệ trong 24 giờ làm việc.\n\nTrân trọng,\nTrung tâm QLTT";
        try {
            $this->mailer->gui(new ThuDienTu($email, $hoTen, "Xác nhận đăng ký lớp {$lop}", $noiDung));
            return true;
        } catch (GuiMailException $e) {
            $this->logger->loi('Không gửi được thư xác nhận cho {email}: {loi}', [
                'email' => $email,
                'loi' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
