<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        public float $tunjangan = 0.0,
        public string $bagian = 'Umum',
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}
