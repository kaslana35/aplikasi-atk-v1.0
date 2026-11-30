<?php
// R-03: pengukur waktu respons sederhana (20 request berurutan).
// Jalankan: php 03-evidence/perf_check.php
$base = getenv('APP_URL') ?: 'http://aplikasiatk.test:8080';
$url = rtrim($base, '/') . '/login.php';
$jumlah = 20;
$waktu = array();
$gagal = 0;

for ($i = 0; $i < $jumlah; $i++) {
    $mulai = microtime(true);
    $isi = @file_get_contents($url);
    $waktu[] = microtime(true) - $mulai;
    if ($isi === false) {
        $gagal++;
    }
}

sort($waktu);
$rata = array_sum($waktu) / $jumlah;
$p95 = $waktu[(int)ceil(0.95 * $jumlah) - 1];

echo "url=$url" . PHP_EOL;
echo "request=$jumlah gagal=$gagal" . PHP_EOL;
printf("rata_rata_detik=%.4f" . PHP_EOL, $rata);
printf("p95_detik=%.4f" . PHP_EOL, $p95);
printf("availability_sesi=%.2f%%" . PHP_EOL, (($jumlah - $gagal) / $jumlah) * 100);
echo "tanggal=" . date('Y-m-d H:i:s') . PHP_EOL;
