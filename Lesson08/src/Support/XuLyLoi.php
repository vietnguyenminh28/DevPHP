<?php

declare(strict_types=1);

namespace App\Support;

use App\Exception\QlttException;
use App\Log\LoggerInterface;
use ErrorException;
use Throwable;

/** Chốt chặn lỗi cuối cùng: chuyển PHP error thành ErrorException, ghi log và hiển thị trang lỗi. */
final class XuLyLoi
{
    public function __construct(
        private readonly string $fileLog = __DIR__ . '/../../storage/logs/app.log',
        private readonly bool $hienChiTiet = false,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public function dangKy(): void
    {
        set_error_handler($this->chuyenLoiThanhNgoaiLe(...));
        set_exception_handler($this->xuLy(...));
    }

    /** Warning, notice, deprecated... đều thành ErrorException để không bị bỏ sót. */
    public function chuyenLoiThanhNgoaiLe(int $muc, string $thongDiep, string $file, int $dong): bool
    {
        if (!(error_reporting() & $muc)) {
            return false;
        }
        throw new ErrorException($thongDiep, 0, $muc, $file, $dong);
    }

    public function xuLy(Throwable $e): void
    {
        $maHttp = $this->maHttp($e);
        $this->ghiLog($e);

        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, $e::class . ': ' . $e->getMessage() . PHP_EOL);
            return;
        }
        if (!headers_sent()) {
            http_response_code($maHttp);
        }
        $thongDiep = $e instanceof QlttException
            ? $e->thongDiepNguoiDung()
            : 'Hệ thống gặp sự cố. Chúng tôi đã ghi nhận và sẽ xử lý.';
        echo $this->trangLoi($maHttp, $thongDiep, $this->hienChiTiet ? $this->chiTiet($e) : '');
    }

    /** Ngoại lệ của ta mang mã HTTP (404, 422...); lỗi lạ coi là 500. */
    private function maHttp(Throwable $e): int
    {
        if ($e instanceof QlttException) {
            $ma = $e->getCode();
            return ($ma >= 400 && $ma < 600) ? $ma : 500;
        }
        return 500;
    }

    private function ghiLog(Throwable $e): void
    {
        if ($this->logger !== null) {
            $this->logger->loi('{lop} ({ma}): {thongDiep} tại {file}:{dong}', [
                'lop' => $e::class,
                'ma' => $e->getCode(),
                'thongDiep' => $e->getMessage(),
                'file' => $e->getFile(),
                'dong' => $e->getLine(),
            ]);
            return;
        }
        $thuMuc = dirname($this->fileLog);
        if (!is_dir($thuMuc)) {
            mkdir($thuMuc, 0777, true);
        }
        $noiDung = sprintf(
            "[%s] %s (%d): %s in %s:%d\n%s\n\n",
            date('Y-m-d H:i:s'),
            $e::class,
            $e->getCode(),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString(),
        );
        file_put_contents($this->fileLog, $noiDung, FILE_APPEND | LOCK_EX);
    }

    private function chiTiet(Throwable $e): string
    {
        return sprintf(
            "%s: %s\nTại: %s:%d\n\nStack trace:\n%s",
            $e::class,
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString(),
        );
    }

    private function trangLoi(int $maHttp, string $thongDiep, string $chiTiet): string
    {
        $esc = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        $khoiChiTiet = $chiTiet !== ''
            ? '<details open style="margin-top:16px;"><summary style="cursor:pointer;font-weight:600;color:#991b1b;">Chi tiết kỹ thuật (APP_DEBUG=true)</summary><pre style="margin-top:8px;">' . $esc($chiTiet) . '</pre></details>'
            : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lỗi {$maHttp} - DevMaster</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="dau-trang">
        <div class="khung">
            <h1>DevMaster</h1>
            <p>Thông báo lỗi hệ thống</p>
        </div>
    </header>
    <main class="khung noi-dung">
        <section class="card">
            <h2>Lỗi {$maHttp}</h2>
            <p class="flash flash-loi">{$esc($thongDiep)}</p>
            <p style="margin-top:12px;">
                <a href="khoa-hoc-ds.php" class="nut-phu">Danh sách khóa học</a>
                <a href="index.php" class="nut-phu">Về trang chủ</a>
            </p>
            {$khoiChiTiet}
        </section>
    </main>
    <footer class="site">&copy; 2026 Trung tâm đào tạo DevMaster</footer>
</body>
</html>
HTML;
    }
}
