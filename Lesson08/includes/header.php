<?php

declare(strict_types=1);

require_once __DIR__ . '/ham.php';
require_once __DIR__ . '/bao-mat.php';

batDauPhien();
$nguoiDung = nguoiDungHienTai();
$dsFlash = layFlash();

$menu = [
    'index.php' => 'Trang chủ',
    'khoa-hoc-ds.php' => 'Khóa học',
    'hoc-phi.php' => 'Học phí',
    'hoc-vien-ds.php' => 'Học viên',
    'danh-ba.php' => 'Danh bạ',
    'hoc-vien-them.php' => 'Đăng ký',
    'bang-diem.php' => 'Bảng điểm',
    'lich-hoc.php' => 'Lịch học',
    'thong-ke.php' => 'Thống kê',
    'he-thong.php' => 'Hệ thống',
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($tieuDe ?? TEN_HE_THONG) ?> - <?= h(TEN_HE_THONG) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="dau-trang">
        <div class="khung">
            <h1><?= h(TEN_HE_THONG) ?></h1>
            <p><?= h($tieuDe ?? '') ?></p>
        </div>
    </header>
    <nav class="menu">
        <div class="khung menu-hang">
            <ul class="menu-danh-sach">
                <?php foreach ($menu as $tep => $nhan): ?>
                    <li>
                        <a href="<?= h($tep) ?>"<?= ($trangHienTai ?? '') === $tep ? ' class="dang-chon"' : '' ?>>
                            <?= h($nhan) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="thanh-nguoi-dung">
                <?php if ($nguoiDung !== null): ?>
                    <span>Xin chào, <strong><?= h($nguoiDung['hoTen']) ?></strong></span>
                    <form method="post" action="dang-xuat.php" class="form-dang-xuat">
                        <?= truongCsrf() ?>
                        <button type="submit" class="nut-phu">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a href="dang-nhap.php" class="nut-phu">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="khung noi-dung">
        <?php foreach ($dsFlash as $tb): ?>
            <div class="flash flash-<?= $tb['loai'] === 'ok' ? 'ok' : 'loi' ?>">
                <?= h($tb['noiDung']) ?>
            </div>
        <?php endforeach; ?>