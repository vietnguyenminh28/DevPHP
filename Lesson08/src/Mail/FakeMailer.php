<?php

declare(strict_types=1);

namespace App\Mail;

use App\Contract\MailerInterface;
use App\Exception\GuiMailException;

final class FakeMailer implements MailerInterface
{
    /** @var list<ThuDienTu> */
    private array $daGui = [];

    public function __construct(private readonly bool $luonThatBai = false)
    {
    }

    public function gui(ThuDienTu $thu): void
    {
        if ($this->luonThatBai) {
            throw new GuiMailException('FakeMailer: giả lập lỗi gửi thư.');
        }
        $this->daGui[] = $thu;
    }

    /** @return list<ThuDienTu> */
    public function daGui(): array
    {
        return $this->daGui;
    }
}
