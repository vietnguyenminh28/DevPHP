<?php

declare(strict_types=1);

namespace App\Model;

use Stringable;

abstract class NguoiDung implements Stringable
{
    /** Tiền tố mã định danh; lớp con ghi đè bằng hằng số riêng của mình. */
    protected const string TIEN_TO = 'ND';

    public function __construct(
        public readonly int $id,
        public readonly string $hoTen,
        public readonly ?string $email,
        public readonly int $namSinh,
    ) {
    }

    /** Phương thức trừu tượng: lớp con BẮT BUỘC cài đặt. */
    abstract public function vaiTro(): string;

    public function tuoi(?int $namHienTai = null): int
    {
        return ($namHienTai ?? (int) date('Y')) - $this->namSinh;
    }

    /** Dùng `static::` (Late Static Binding): lấy tiền tố của lớp THỰC SỰ của đối tượng, không phải của lớp cha. */
    public function maDinhDanh(): string
    {
        return sprintf('%s%05d', static::TIEN_TO, $this->id);
    }

    /** `final`: lớp con không được ghi đè, để quy tắc người lớn thống nhất ở mọi nơi. */
    final public function laNguoiLon(?int $namHienTai = null): bool
    {
        return $this->tuoi($namHienTai) >= 18;
    }

    public function gioiThieu(): string
    {
        return sprintf('%s %s (%s)', $this->vaiTro(), $this->hoTen, $this->maDinhDanh());
    }

    public function __toString(): string
    {
        return $this->gioiThieu();
    }
}
