<?php
declare(strict_types=1);

namespace Lab13\Contracts;

interface RepositorySiswaInterface
{
    public function simpan(array $data): bool;
    public function hitungTotal(): int;
}
