<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Contracts/Diskon.php';
require_once __DIR__ . '/../src/Contracts/RepositorySiswaInterface.php';
require_once __DIR__ . '/../src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/../src/Services/LayananPendaftaranSiswa.php';

use Lab13\Contracts\RepositorySiswaInterface;
use Lab13\Discounts\DiskonPelajar;
use Lab13\Services\LayananPendaftaranSiswa;

// Implementasi sederhana di memori untuk mendemonstrasikan Dependency Injection
$repoDummy = new class implements RepositorySiswaInterface {
    private array $items = [];

    public function simpan(array $data): bool
    {
        $this->items[] = $data;
        return true;
    }

    public function hitungTotal(): int
    {
        return count($this->items);
    }
};

$layanan = new LayananPendaftaranSiswa($repoDummy, new DiskonPelajar());
$hasil = $layanan->daftarkan(
    ['nis' => '2026010', 'nama' => 'Nadia Rahma'],
    100000.0
);

echo json_encode($hasil, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
