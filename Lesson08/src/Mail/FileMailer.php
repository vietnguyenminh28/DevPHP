<?php

declare(strict_types=1);

namespace App\Mail;

use App\Contract\MailerInterface;
use App\Exception\GuiMailException;
use App\Log\LoggerInterface;
use DateTimeImmutable;

/** Ghi thư ra file trong storage/mail/ (dùng khi học hoặc kiểm thử cục bộ, không cần SMTP). */
final class FileMailer implements MailerInterface
{
    public function __construct(
        private readonly string $thuMuc,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public function gui(ThuDienTu $thu): void
    {
        if (!is_dir($this->thuMuc) && !mkdir($this->thuMuc, 0775, true) && !is_dir($this->thuMuc)) {
            throw new GuiMailException("Không tạo được thư mục lưu thư: {$this->thuMuc}");
        }

        $luc = (new DateTimeImmutable())->format('Y-m-d H:i:s');
        $noiDung = <<<TEXT
Thời gian: {$luc}
Người nhận: {$thu->tenNguoiNhan} <{$thu->nguoiNhan}>
Tiêu đề: {$thu->tieuDe}
----------------------------------------
{$thu->noiDungText}
TEXT;
        if ($thu->noiDungHtml !== '') {
            $noiDung .= "\n----------------------------------------\n[HTML]\n" . $thu->noiDungHtml;
        }
        $noiDung .= "\n";

        $tenFile = sprintf('%s-%s.txt', date('Ymd-His'), bin2hex(random_bytes(4)));
        $duongDan = rtrim($this->thuMuc, '/\\') . '/' . $tenFile;
        if (file_put_contents($duongDan, $noiDung, LOCK_EX) === false) {
            throw new GuiMailException("Không ghi được file thư: {$duongDan}");
        }

        $this->logger?->thongTin('Đã lưu thư "{tieuDe}" tới {den} ({file})', [
            'tieuDe' => $thu->tieuDe,
            'den' => $thu->nguoiNhan,
            'file' => $tenFile,
        ]);
    }
}
