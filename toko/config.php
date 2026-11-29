<?php
date_default_timezone_set("Asia/Jakarta");
// R-12: jangan sembunyikan error; tulis ke file log di luar direktori web.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
$log_dir = dirname(__DIR__).'/logs';
if(!is_dir($log_dir)){
    mkdir($log_dir, 0755, true);
}
ini_set('error_log', $log_dir.'/php_error.log');

	// sesuaikan dengan server anda
	$host 	= 'localhost'; // host server
	$user 	= 'root';  // username server
	$pass 	= ''; // password server, kalau pakai xampp kosongin saja
	$dbname = 'toko'; // nama database anda

	try{
		$config = new PDO("mysql:host=$host;dbname=$dbname;", $user,$pass);
		//echo 'sukses';
	}catch(PDOException $e){
		echo 'KONEKSI GAGAL' .$e -> getMessage();
	}

	$view = 'fungsi/view/view.php'; // direktori fungsi select data
?>

