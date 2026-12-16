<?php

declare(strict_types=1);

use App\Contract\MailerInterface;
use App\Log\FileLogger;
use App\Log\LoggerInterface;
use App\Log\MucLog;
use App\Mail\FileMailer;
use App\Mail\SmtpMailer;
use App\Support\Config;
use App\Support\XuLyLoi;
use Dotenv\Dotenv;

// 1. Autoload của Composer: nạp lớp của dự án (PSR-4) lẫn thư viện bên thứ ba; không còn require_once từng lớp
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Nạp .env vào $_ENV (không ghi đè biến môi trường có sẵn của máy chủ)
const THU_MUC_GOC = __DIR__ . '/..';
Dotenv::createImmutable(THU_MUC_GOC)->safeLoad();
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'Asia/Ho_Chi_Minh');

/** Cấu hình dùng chung (tạo một lần). */
function cauHinh(): Config
{
    static $cfg = null;
    return $cfg ??= new Config($_ENV);
}

/** Logger dùng chung theo cấu hình LOG_LEVEL. */
function nhatKy(): LoggerInterface
{
    static $log = null;
    return $log ??= new FileLogger(
        THU_MUC_GOC . '/storage/logs',
        MucLog::tuChuoi(cauHinh()->chuoi('LOG_LEVEL', 'info'))
    );
}

/** Mailer theo MAIL_DRIVER: smtp (PHPMailer) hoặc file (ghi ra storage/mail). */
function guiThu(): MailerInterface
{
    static $m = null;
    $cfg = cauHinh();
    return $m ??= match ($cfg->chuoi('MAIL_DRIVER', 'file')) {
        'smtp' => new SmtpMailer(
            $cfg->chuoi('MAIL_HOST'),
            $cfg->so('MAIL_PORT', 25),
            $cfg->chuoi('MAIL_FROM_ADDRESS'),
            $cfg->chuoi('MAIL_FROM_NAME', 'QLTT'),
            $cfg->chuoi('MAIL_USERNAME', ''),
            $cfg->chuoi('MAIL_PASSWORD', ''),
            $cfg->chuoi('MAIL_ENCRYPTION', ''),
            nhatKy(),
        ),
        default => new FileMailer(THU_MUC_GOC . '/storage/mail', nhatKy()),
    };
}

// 3. Chốt chặn lỗi toàn cục: chỉ hiện chi tiết kỹ thuật khi APP_DEBUG=true
(new XuLyLoi(
    THU_MUC_GOC . '/storage/logs/app.log',
    cauHinh()->logic('APP_DEBUG', false),
    nhatKy(),
))->dangKy();
