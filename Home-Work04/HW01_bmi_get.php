<?php

declare(strict_types=1);

function h(string $giaTri): string
{
    return htmlspecialchars($giaTri, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function phanLoaiBmi(float $bmi): string
{
    return match (true) {
        $bmi < 18.5 => 'Gầy',
        $bmi < 23.0 => 'Bình thường',
        $bmi < 25.0 => 'Thừa cân',
        default => 'Béo phì',
    };
}

$chieuCaoRaw = trim((string) ($_GET['chieuCao'] ?? ''));
$canNangRaw = trim((string) ($_GET['canNang'] ?? ''));
$daGui = isset($_GET['chieuCao']) || isset($_GET['canNang']);

$loi = [];
$ketQua = null;

if ($daGui) {
    $chieuCao = filter_var($chieuCaoRaw, FILTER_VALIDATE_FLOAT);
    $canNang = filter_var($canNangRaw, FILTER_VALIDATE_FLOAT);

    if ($chieuCao === false || $chieuCao < 100 || $chieuCao > 250) {
        $loi['chieuCao'] = 'Chiều cao phải nằm trong khoảng từ 100 đến 250 cm.';
    }
    if ($canNang === false || $canNang < 20 || $canNang > 300) {
        $loi['canNang'] = 'Cân nặng phải nằm trong khoảng từ 20 đến 300 kg.';
    }

    if ($loi === [] && $chieuCao !== false && $canNang !== false) {
        $chieuCaoMet = $chieuCao / 100;
        $bmi = $canNang / ($chieuCaoMet * $chieuCaoMet);
        $ketQua = [
            'bmi' => $bmi,
            'phanLoai' => phanLoaiBmi($bmi),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HW01 - Tính BMI</title>
</head>
<body>
    <h1>Tính chỉ số BMI (Chuẩn châu Á)</h1>
    <form method="get" novalidate>
        <div>
            <label for="chieuCao">Chiều cao (cm):</label>
            <input type="text" id="chieuCao" name="chieuCao" value="<?= h($chieuCaoRaw) ?>">
            <?php if (isset($loi['chieuCao'])): ?>
                <p style="color: red;"><?= h($loi['chieuCao']) ?></p>
            <?php endif; ?>
        </div>
        <div>
            <label for="canNang">Cân nặng (kg):</label>
            <input type="text" id="canNang" name="canNang" value="<?= h($canNangRaw) ?>">
            <?php if (isset($loi['canNang'])): ?>
                <p style="color: red;"><?= h($loi['canNang']) ?></p>
            <?php endif; ?>
        </div>
        <button type="submit">Tính BMI</button>
    </form>

    <?php if ($ketQua !== null): ?>
        <p>
            Chỉ số BMI: <strong><?= number_format($ketQua['bmi'], 1, ',', '.') ?></strong>
            — Phân loại: <strong><?= h($ketQua['phanLoai']) ?></strong>
        </p>
    <?php endif; ?>
</body>
</html>