<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';
require_once __DIR__ . '/includes/ham.php';
require_once __DIR__ . '/includes/bao-mat.php';

batDauPhien();
yeuCauDangNhap();

$cfg = cauHinh();
$thongSo = [
    'APP_ENV' => $cfg->chuoi('APP_ENV', 'production'),
    'APP_DEBUG' => $cfg->logic('APP_DEBUG', false) ? 'true' : 'false',
    'LOG_LEVEL' => $cfg->chuoi('LOG_LEVEL', 'info'),
    'MAIL_DRIVER' => $cfg->chuoi('MAIL_DRIVER', 'file'),
    'MAIL_HOST' => $cfg->chuoi('MAIL_HOST', '(không đặt)'),
    'MAIL_PASSWORD' => $cfg->chuoi('MAIL_PASSWORD', '') === '' ? '(trống)' : '******', // không bao giờ in bí mật
];

$fileLog = THU_MUC_GOC . '/storage/logs/qltt-' . date('Y-m-d') . '.log';
$dongLogCuoi = [];
if (is_file($fileLog)) {
    $tatCaDong = file($fileLog, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (is_array($tatCaDong)) {
        $dongLogCuoi = array_slice($tatCaDong, -15);
    }
}

$thuMucMail = THU_MUC_GOC . '/storage/mail';
$dsThu = [];
if (is_dir($thuMucMail)) {
    $cacFile = scandir($thuMucMail, SCANDIR_SORT_DESCENDING);
    if (is_array($cacFile)) {
        foreach ($cacFile as $tenFile) {
            if ($tenFile !== '.' && $tenFile !== '..' && $tenFile !== '.gitkeep') {
                $dsThu[] = $tenFile;
            }
        }
    }
}

$tieuDe = 'Thông tin hệ thống';
$trangHienTai = 'he-thong.php';
require_once __DIR__ . '/includes/header.php';
?>
        <section class="card">
            <h2>Cấu hình hiện hành</h2>
            <table class="info">
                <?php foreach ($thongSo as $khoa => $giaTri): ?>
                    <tr>
                        <th><?= h($khoa) ?></th>
                        <td><code><?= h($giaTri) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section class="card">
            <h2>15 dòng nhật ký cuối (<?= h(basename($fileLog)) ?>)</h2>
            <?php if ($dongLogCuoi === []): ?>
                <p>Chưa có dòng nhật ký nào trong hôm nay.</p>
            <?php else: ?>
                <pre><?= h(implode("\n", $dongLogCuoi)) ?></pre>
            <?php endif; ?>
        </section>

        <section class="card">
            <h2>Thư đã gửi (storage/mail)</h2>
            <?php if ($dsThu === []): ?>
                <p>Chưa có thư nào được lưu.</p>
            <?php else: ?>
                <table class="bang">
                    <tr><th>Tên file</th><th>Kích thước</th><th>Nội dung tóm tắt</th></tr>
                    <?php foreach (array_slice($dsThu, 0, 10) as $tenFile): ?>
                        <?php $duongDan = $thuMucMail . '/' . $tenFile; ?>
                        <tr>
                            <td><?= h($tenFile) ?></td>
                            <td class="so"><?= number_format((int) filesize($duongDan)) ?> B</td>
                            <td><pre style="margin:0;max-height:140px;"><?= h((string) file_get_contents($duongDan, false, null, 0, 500)) ?></pre></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
