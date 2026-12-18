<?php
declare(strict_types=1);

namespace Lab13;

use Lab13\Contracts\Diskon;

final class Kasir
{
    public function bayar(float $total, Diskon $diskon): float
    {
        return $diskon->hitung($total);
    }
}
