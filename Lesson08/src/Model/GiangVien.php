<?php

declare(strict_types=1);

namespace App\Model;

use App\Concern\CoDauThoiGian;
use InvalidArgumentException;

final class GiangVien extends NguoiDung
{
    use CoDauThoiGian;

    protected const string TIEN_TO = 'GV';

    public function __construct(
        int $id,
        string $hoTen,
        ?string $email,
        int $namSinh,
        public readonly string $chuyenMon,
        public readonly int $luongGio,
        private int $soGioDay = 0,
    ) {
        parent::__construct($id, $hoTen, $email, $namSinh);
        if ($luongGio <= 0 || $soGioDay < 0) {
            throw new InvalidArgumentException('Lương giờ phải lớn hơn 0 và số giờ dạy không âm.');
        }
        $this->danhDauTao();
    }

    public static function tuMang(array $dl): self
    {
        return new self(
            $dl['id'],
            $dl['hoTen'],
            $dl['email'] ?? null,
            $dl['namSinh'],
            $dl['chuyenMon'],
            $dl['luongGio'],
            $dl['soGioDay'] ?? 0,
        );
    }

    public function vaiTro(): string
    {
        return 'Giảng viên';
    }

    public function ghiNhanGioDay(int $soGio): void
    {
        if ($soGio <= 0) {
            throw new InvalidArgumentException('Số giờ dạy phải lớn hơn 0.');
        }
        $this->soGioDay += $soGio;
        $this->chamCapNhat();
    }

    public function soGioDay(): int
    {
        return $this->soGioDay;
    }

    public function thuLao(): int
    {
        return $this->soGioDay * $this->luongGio;
    }

    public function gioiThieu(): string
    {
        return parent::gioiThieu() . ' - chuyên môn ' . $this->chuyenMon;
    }
}
