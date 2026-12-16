<?php

declare(strict_types=1);

namespace App\Log;

use DateTimeImmutable;
use Stringable;

/** Ghi nhật ký ra file theo ngày trong storage/logs/qltt-<ngày>.log. */
final class FileLogger extends LoggerCoBan
{
    public function __construct(
        private readonly string $thuMuc,
        private readonly MucLog $mucToiThieu = MucLog::ThongTin,
    ) {
    }

    public function ghi(MucLog $muc, string $thongDiep, array $nguCanh = []): void
    {
        if ($muc->value < $this->mucToiThieu->value) {
            return;
        }
        $dong = sprintf(
            "[%s] %s: %s\n",
            (new DateTimeImmutable())->format('Y-m-d H:i:s'),
            $muc->nhan(),
            $this->noiSuy($thongDiep, $nguCanh),
        );
        if (!is_dir($this->thuMuc)) {
            @mkdir($this->thuMuc, 0775, true);
        }
        // LOCK_EX: hai yêu cầu cùng ghi không làm lẫn dòng; @ để lỗi ghi log không làm hỏng trang
        $file = $this->duongDanHomNay();
        @file_put_contents($file, $dong, FILE_APPEND | LOCK_EX);
    }

    public function duongDanHomNay(): string
    {
        return rtrim($this->thuMuc, '/\\') . '/qltt-' . date('Y-m-d') . '.log';
    }

    /** @param array<string, mixed> $nguCanh */
    private function noiSuy(string $thongDiep, array $nguCanh): string
    {
        $thayThe = [];
        foreach ($nguCanh as $khoa => $giaTri) {
            if (is_scalar($giaTri) || $giaTri === null || $giaTri instanceof Stringable) {
                $thayThe['{' . $khoa . '}'] = (string) $giaTri;
            } else {
                $thayThe['{' . $khoa . '}'] = (string) json_encode($giaTri, JSON_UNESCAPED_UNICODE);
            }
        }
        return strtr($thongDiep, $thayThe);
    }
}
