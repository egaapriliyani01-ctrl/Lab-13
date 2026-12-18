<?php
declare(strict_types=1);

namespace Lab13\Discounts;

use Lab13\Contracts\Diskon;

final class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0.0, $total);
    }
}
