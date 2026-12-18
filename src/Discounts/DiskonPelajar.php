<?php
declare(strict_types=1);

namespace Lab13\Discounts;

use Lab13\Contracts\Diskon;

final class DiskonPelajar implements Diskon
{
    private const PERSEN_POTONGAN = 0.10; // Diskon 10%

    public function hitung(float $total): float
    {
        $hasil = $total * (1.0 - self::PERSEN_POTONGAN);
        return max(0.0, $hasil);
    }
}
