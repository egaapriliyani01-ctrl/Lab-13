<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Contracts/Diskon.php';
require_once __DIR__ . '/../src/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/../src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/../src/Discounts/DiskonMember.php';
require_once __DIR__ . '/../src/Kasir.php';

use Lab13\Discounts\DiskonMember;
use Lab13\Discounts\DiskonPelajar;
use Lab13\Discounts\TanpaDiskon;
use Lab13\Kasir;

$kasir = new Kasir();
$totalAwal = 100000.0;

echo 'Tanpa Diskon : ' . $kasir->bayar($totalAwal, new TanpaDiskon()) . PHP_EOL;
echo 'Diskon Pelajar: ' . $kasir->bayar($totalAwal, new DiskonPelajar()) . PHP_EOL;
echo 'Diskon Member : ' . $kasir->bayar($totalAwal, new DiskonMember()) . PHP_EOL;
