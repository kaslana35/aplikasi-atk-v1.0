<?php
/*
 * R-02: test runner otomatis tanpa dependency eksternal.
 * Jalankan: php 06-metrik/run_tests.php
 * Membuat DB uji dari fixture, menjalankan 12 test, lalu menghapus DB uji.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$db_uji = 'toko_test_otomatis';
putenv('DB_NAME=' . $db_uji);

$root = dirname(__DIR__, 2) . '/toko/';
$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$admin = new PDO("mysql:host={$db_host}", $db_user, $db_pass);
$admin->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$admin->exec('DROP DATABASE IF EXISTS ' . $db_uji);
$admin->exec('CREATE DATABASE ' . $db_uji);
$admin->exec('USE ' . $db_uji);
$fixture = file_get_contents(__DIR__ . '/fixture_test.sql');
$admin->exec($fixture);

require $root . 'config.php';
require $root . 'fungsi/checkout.php';
require $root . 'fungsi/view/view.php';

$_SESSION['csrf_token'] = csrf_token();
$hasil = array();
function uji($id, $nama, $kondisi, $detail = ''){
    global $hasil;
    $hasil[] = array('id' => $id, 'nama' => $nama, 'lulus' => (bool)$kondisi, 'detail' => $detail);
}

try{
    uji('AUT-01', 'Koneksi PDO ke database uji', $config instanceof PDO);
    uji('AUT-02', 'Kredensial dibaca dari environment', $dbname === $db_uji, $dbname);

    $pass_lama = $config->query("SELECT pass FROM login WHERE user='admin'")->fetchColumn();
    uji('AUT-03', 'Hash MD5 lama masih diverifikasi', hash_equals(md5('admin'), $pass_lama));

    $hash_baru = password_hash('admin', PASSWORD_DEFAULT);
    uji('AUT-04', 'password_verify benar/salah', password_verify('admin', $hash_baru) && !password_verify('salah', $hash_baru));

    $_POST['csrf_token'] = csrf_token();
    $csrf_benar = csrf_check();
    $_POST['csrf_token'] = 'token-salah';
    $csrf_salah = csrf_check();
    unset($_POST['csrf_token']);
    uji('AUT-05', 'CSRF token valid diterima, invalid ditolak', $csrf_benar && !$csrf_salah);

    uji('AUT-06', 'Whitelist modul menolak traversal', modul_diizinkan('user') && !modul_diizinkan('../../config'));

    $file = sys_get_temp_dir() . '/bukan_gambar.jpg';
    file_put_contents($file, 'ini teks biasa');
    $mime = function_exists('mime_content_type') ? mime_content_type($file) : '';
    $ditolak = ($mime !== 'image/jpeg' && $mime !== 'image/png') || @getimagesize($file) === false;
    uji('AUT-07', 'File teks berekstensi .jpg ditolak', $ditolak, $mime);
    unlink($file);

    uji('AUT-08', 'Error dicatat ke log, tidak ditampilkan', ini_get('log_errors') === '1' && ini_get('display_errors') === '0');

    $cart = $config->query('SELECT p.*, b.nama_barang FROM penjualan p LEFT JOIN barang b ON p.id_barang=b.id_barang')->fetchAll(PDO::FETCH_ASSOC);
    $checkout = proses_checkout($config, $cart, 8000);
    $stok = $config->query("SELECT stok FROM barang WHERE id_barang='BR001'")->fetchColumn();
    uji('AUT-09', 'Checkout sukses, total dari DB, stok berkurang', $checkout['success'] && $checkout['total'] == 8000 && $stok == 3, $checkout['message']);

    $sebelum = $config->query('SELECT COUNT(*) FROM nota')->fetchColumn();
    $config->exec("UPDATE barang SET stok=0 WHERE id_barang='BR001'");
    $gagal = proses_checkout($config, $cart, 8000);
    $sesudah = $config->query('SELECT COUNT(*) FROM nota')->fetchColumn();
    uji('AUT-10', 'Stok kurang ditolak & transaksi di-rollback', !$gagal['success'] && strpos($gagal['message'], 'tidak cukup') !== false && $sebelum == $sesudah, $gagal['message']);

    $lihat = new view($config);
    $struk = $lihat->struk('TAA2020-11-050001');
    uji('AUT-11', 'Struk diambil dari detail_nota', count($struk) === 1 && $struk[0]['nama_barang'] === 'Pulpen Hitam');

    $laporan = $lihat->jual();
    uji('AUT-12', 'Query laporan penjualan valid', is_array($laporan) && count($laporan) >= 1);

    uji('AUT-13', 'Whitelist menerima sub-modul & menolak traversal',
        modul_diizinkan('barang/edit') && modul_diizinkan('barang/details') && !modul_diizinkan('../../config'));

    $sumber_laporan = file_get_contents($root . 'admin/module/laporan/index.php');
    uji('AUT-14', 'Form cari laporan memiliki token CSRF', strpos($sumber_laporan, 'csrf_input()') !== false);

    $config->exec("UPDATE barang SET stok=3 WHERE id_barang='BR001'");
    $baris = $config->query('SELECT p.*, b.nama_barang FROM penjualan p LEFT JOIN barang b ON p.id_barang=b.id_barang LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    $dua_baris = array($baris, $baris);
    $gagal_agregat = proses_checkout($config, $dua_baris, 16000);
    $pesan_agregat = $gagal_agregat['message'];
    $config->exec("UPDATE barang SET stok=5 WHERE id_barang='BR001'");
    $sukses_agregat = proses_checkout($config, $dua_baris, 16000);
    $stok_akhir = $config->query("SELECT stok FROM barang WHERE id_barang='BR001'")->fetchColumn();
    uji('AUT-15', 'Stok diagregat per barang (2 baris @2)',
        !$gagal_agregat['success'] && strpos($pesan_agregat, 'diminta 4') !== false
        && strpos($pesan_agregat, 'tersedia 3') !== false
        && $sukses_agregat['success'] && $stok_akhir == 1,
        $pesan_agregat);

    $periode = $lihat->periode_jual('12-2026');
    uji('AUT-16', 'Laporan periode memakai total item, bukan nota.total',
        count($periode) === 1 && (float)$periode[0]['total'] === 8000.0,
        'total=' . (isset($periode[0]['total']) ? $periode[0]['total'] : 'tidak ada'));
}catch(Exception $e){
    uji('AUT-ERR', 'Tidak ada exception saat eksekusi', false, $e->getMessage());
}finally{
    $admin->exec('DROP DATABASE IF EXISTS ' . $db_uji);
}

$lulus = 0;
foreach($hasil as $h){
    if($h['lulus']) $lulus++;
}
$total = count($hasil);
$pass_rate = $total ? round($lulus / $total * 100, 2) : 0;

echo "ID\tSTATUS\tNAMA\tDETAIL\n";
foreach($hasil as $h){
    echo $h['id'] . "\t" . ($h['lulus'] ? 'LULUS' : 'GAGAL') . "\t" . $h['nama'] . "\t" . $h['detail'] . "\n";
}
echo "pass_rate={$pass_rate}% ({$lulus}/{$total})\n";

$md = "# Hasil Test Otomatis (R-02)\n\n";
$md .= "Tanggal: " . date('Y-m-d H:i:s') . "\n";
$md .= "Runner: `06-metrik/run_tests.php`\n\n";
$md .= "| ID | Status | Nama | Detail |\n|---|---|---|---|\n";
foreach($hasil as $h){
    $md .= '| ' . $h['id'] . ' | ' . ($h['lulus'] ? 'LULUS' : 'GAGAL') . ' | ' . $h['nama'] . ' | ' . $h['detail'] . " |\n";
}
$md .= "\nPass rate = **{$pass_rate}% ({$lulus}/{$total})**\n";
file_put_contents(__DIR__ . '/Hasil_Test_Otomatis.md', $md);
