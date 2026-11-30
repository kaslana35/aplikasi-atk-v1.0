<?php
/*
 * R-03: probe availability sederhana.
 * Jalankan: php 03-evidence/availability_probe.php [jumlah] [interval_detik]
 * Contoh:   php 03-evidence/availability_probe.php 10 3
 * Hasil ditulis ke 03-evidence/availability_log.csv
 */
$base = getenv('APP_URL') ?: 'http://aplikasiatk.test:8080';
$url = rtrim($base, '/') . '/login.php';
$jumlah = isset($argv[1]) ? max(1, (int)$argv[1]) : 10;
$interval = isset($argv[2]) ? max(0, (int)$argv[2]) : 3;
$file = __DIR__ . '/availability_log.csv';

$baris = array();
for ($i = 0; $i < $jumlah; $i++) {
    $mulai = microtime(true);
    $isi = @file_get_contents($url);
    $success = $isi !== false && strpos($isi, 'form-login') !== false;
    $waktu = microtime(true) - $mulai;
    $baris[] = array(date('Y-m-d H:i:s'), $success ? 'UP' : 'DOWN', sprintf('%.4f', $waktu));
    file_put_contents($file, implode(',', $baris[count($baris) - 1]) . PHP_EOL, FILE_APPEND | LOCK_EX);
    if ($i < $jumlah - 1 && $interval > 0) {
        sleep($interval);
    }
}

$up = 0;
foreach ($baris as $b) {
    if ($b[1] === 'UP') $up++;
}
$availability = round($up / $jumlah * 100, 2);
echo "probe=$jumlah up=$up down=" . ($jumlah - $up) . PHP_EOL;
echo "availability_sesi={$availability}%" . PHP_EOL;
echo "log=$file" . PHP_EOL;
