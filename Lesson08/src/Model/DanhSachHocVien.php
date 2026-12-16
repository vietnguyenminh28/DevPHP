<?php

declare(strict_types=1);

namespace App\Model;

use Countable;
use Generator;
use InvalidArgumentException;
use IteratorAggregate;

final class DanhSachHocVien implements Countable, IteratorAggregate
{
    /** @var list<HocVien> */
    private array $ds = [];

    public function __construct(HocVien ...$hocVien)
    {
        foreach ($hocVien as $hv) {
            $this->them($hv);
        }
    }

    public function them(HocVien $hv): void
    {
        if ($this->tim($hv->id) !== null) {
            throw new InvalidArgumentException("Học viên {$hv->maHocVien()} đã có trong danh sách.");
        }
        $this->ds[] = $hv;
    }

    public function tim(int $id): ?HocVien
    {
        foreach ($this->ds as $hv) {
            if ($hv->id === $id) {
                return $hv;
            }
        }
        return null;
    }

    public function count(): int
    {
        return count($this->ds);
    }

    /** @return Generator<int, HocVien> */
    public function getIterator(): Generator
    {
        yield from $this->ds;
    }

    /** Trả về danh sách MỚI chứa các học viên thỏa điều kiện (danh sách gốc không đổi). */
    public function loc(callable $dieuKien): self
    {
        return new self(...array_filter($this->ds, $dieuKien));
    }

    /** Trả về danh sách MỚI đã sắp xếp theo hàm so sánh. */
    public function sapXep(callable $soSanh): self
    {
        $ban = $this->ds;
        usort($ban, $soSanh);
        return new self(...$ban);
    }

    /** @return list<HocVien> */
    public function toArray(): array
    {
        return $this->ds;
    }
}
