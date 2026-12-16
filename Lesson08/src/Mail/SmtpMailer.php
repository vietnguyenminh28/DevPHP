<?php

declare(strict_types=1);

namespace App\Mail;

use App\Contract\MailerInterface;
use App\Exception\GuiMailException;
use App\Log\LoggerInterface;
use PHPMailer\PHPMailer\Exception as PhpMailerException;
use PHPMailer\PHPMailer\PHPMailer;

/** Gửi thư qua giao thức SMTP bằng thư viện PHPMailer. */
final class SmtpMailer implements MailerInterface
{
    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $tuEmail,
        private readonly string $tuTen,
        private readonly string $taiKhoan = '',
        private readonly string $matKhau = '',
        private readonly string $maHoa = '',
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public function gui(ThuDienTu $thu): void
    {
        $mail = new PHPMailer(true); // true: thư viện ném Exception thay vì trả về false
        try {
            $mail->isSMTP();
            $mail->Host = $this->host;
            $mail->Port = $this->port;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->SMTPAuth = $this->taiKhoan !== '';
            if ($this->taiKhoan !== '') {
                $mail->Username = $this->taiKhoan;
                $mail->Password = $this->matKhau;
            }
            $mail->SMTPSecure = $this->maHoa; // '', 'tls' hoặc 'ssl'
            $mail->SMTPAutoTLS = $this->maHoa !== '';
            $mail->Timeout = 10;

            $mail->setFrom($this->tuEmail, $this->tuTen);
            $mail->addAddress($thu->nguoiNhan, $thu->tenNguoiNhan);
            $mail->Subject = $thu->tieuDe;
            if ($thu->noiDungHtml !== '') {
                $mail->isHTML(true);
                $mail->Body = $thu->noiDungHtml;
                $mail->AltBody = $thu->noiDungText;
            } else {
                $mail->Body = $thu->noiDungText;
            }
                        
            $mail->send();
            $this->logger?->thongTin('Đã gửi thư "{tieuDe}" tới {den}', [
                'tieuDe' => $thu->tieuDe,
                'den' => $thu->nguoiNhan,
            ]);
        } catch (PhpMailerException $e) {
            // Bọc ngoại lệ của thư viện thành ngoại lệ của ta, giữ nguyên nhân gốc
            throw new GuiMailException('Gửi thư thất bại: ' . $mail->ErrorInfo, 502, $e);
        }
    }
}
