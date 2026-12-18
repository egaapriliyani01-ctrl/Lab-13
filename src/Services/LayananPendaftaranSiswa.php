<?php
declare(strict_types=1);

namespace Lab13\Services;

use Lab13\Contracts\Diskon;
use Lab13\Contracts\RepositorySiswaInterface;

final class LayananPendaftaranSiswa
{
    public function __construct(
        private RepositorySiswaInterface $repository,
        private Diskon $biayaDiskon
    ) {}

    public function daftarkan(array $dataSiswa, float $biayaPendaftaran): array
    {
        $tersimpan = $this->repository->simpan($dataSiswa);
        $totalBayar = $this->biayaDiskon->hitung($biayaPendaftaran);

        return [
            'status'      => $tersimpan ? 'berhasil' : 'gagal',
            'total_bayar' => $totalBayar,
            'total_siswa' => $this->repository->hitungTotal(),
        ];
    }
}
