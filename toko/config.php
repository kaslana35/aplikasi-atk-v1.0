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

	// R-07: kredensial dibaca dari environment; fallback untuk lingkungan lokal
	$host 	= getenv('DB_HOST') ?: 'localhost';
	$user 	= getenv('DB_USER') ?: 'root';
	$pass 	= getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
	$dbname = getenv('DB_NAME') ?: 'toko';

	try{
		$config = new PDO("mysql:host=$host;dbname=$dbname;", $user,$pass);
		//echo 'sukses';
	}catch(PDOException $e){
		echo 'KONEKSI GAGAL' .$e -> getMessage();
	}

	// R-05: token CSRF untuk seluruh form POST
	if(session_status() === PHP_SESSION_NONE){
		session_start();
	}
	function csrf_token(){
		if(empty($_SESSION['csrf_token'])){
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		return $_SESSION['csrf_token'];
	}
	function csrf_input(){
		return '<input type="hidden" name="csrf_token" value="'.csrf_token().'">';
	}
	function csrf_check(){
		$token = isset($_POST['csrf_token']) ? $_POST['csrf_token']
			: (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
		return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
	}
	function modul_diizinkan($page){
		$daftar = array('barang','barang/edit','barang/details','kategori','user','jual','laporan','pengaturan');
		return in_array($page, $daftar, true);
	}

	$view = 'fungsi/view/view.php'; // direktori fungsi select data
?>

