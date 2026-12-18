<?php
declare(strict_types=1);

namespace Lab13\Discounts;

use Lab13\Contracts\Diskon;

final class DiskonMember implements Diskon
{
    private const POTONGAN_TETAP = 5000.0; // Potong 5.000

    public function hitung(float $total): float
    {
        return max(0.0, $total - self::POTONGAN_TETAP);
    }
}
