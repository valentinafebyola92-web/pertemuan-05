<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$guru = new Guru('Budi', 4000000.0, 24, 50000.0);       // 4.000.000 + (24 x 50.000) = 5.200.000
$staf = new Staf('Siti', 3500000.0, 500000.0, 'TU');     // 3.500.000 + 500.000 = 4.000.000
$honorer = new Honorer('Andi', 25000.0, 80);             // 25.000 x 80 = 2.000.000

$sekolah = new Sekolah('SDN 2 Ketapang');
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo $guru->info() . "\n";
echo $staf->info() . "\n";
echo $honorer->info() . "\n";
echo "Total Gaji Sekolah: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

/*
 * Catatan Error saat mencoba override method final info():
 *
 * Jika di dalam class anak (misalnya Guru) ditulis:
 * public function info(): string { return 'custom'; }
 *
 * PHP akan menolak saat kompilasi dengan Fatal Error:
 * Fatal error: Cannot override final method Pegawai::info()
 */
