<?php

declare(strict_types=1);

namespace App\Contract;

use App\Mail\ThuDienTu;

interface MailerInterface
{
    public function gui(ThuDienTu $thu): void;
}
