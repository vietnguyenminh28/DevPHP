<?php

declare(strict_types=1);

namespace App\Support;

use App\Exception\CauHinhException;

/** Đọc biến môi trường theo đúng kiểu (chuỗi, số, logic); ném CauHinhException khi thiếu hoặc sai kiểu. */
final class Config
{
    /** @param array<string, mixed> $env */
    public function __construct(
        private readonly array $env,
    ) {
    }

    public function chuoi(string $khoa, ?string $macDinh = null): string
    {
        $v = $this->env[$khoa] ?? null;
        if ($v === null || $v === '') {
            return $macDinh ?? throw CauHinhException::thieuKhoa($khoa);
        }
        return (string) $v;
    }

    public function so(string $khoa, ?int $macDinh = null): int
    {
        $v = $this->env[$khoa] ?? null;
        if ($v === null || $v === '') {
            return $macDinh ?? throw CauHinhException::thieuKhoa($khoa);
        }
        $so = filter_var($v, FILTER_VALIDATE_INT);
        if ($so === false) {
            throw CauHinhException::giaTriSai($khoa, 'số nguyên', (string) $v);
        }
        return $so;
    }

    public function logic(string $khoa, ?bool $macDinh = null): bool
    {
        $v = $this->env[$khoa] ?? null;
        if ($v === null || $v === '') {
            return $macDinh ?? throw CauHinhException::thieuKhoa($khoa);
        }
        $kq = filter_var($v, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
        if ($kq === null) {
            throw CauHinhException::giaTriSai($khoa, 'boolean', (string) $v);
        }
        return $kq;
    }
}
