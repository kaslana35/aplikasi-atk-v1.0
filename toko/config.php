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
	$host 	= getenv('DB_HOST') ?: '127.0.0.1';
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

	// Validasi input master barang
	function teks_bersih($nilai, $maks = 255){
		$nilai = is_scalar($nilai) ? (string)$nilai : '';
		$nilai = trim(strip_tags($nilai));
		return function_exists('mb_substr') ? mb_substr($nilai, 0, $maks) : substr($nilai, 0, $maks);
	}
	function id_barang_valid($id){
		return (bool)preg_match('/^[A-Za-z0-9_-]{1,50}$/', (string)$id);
	}
	function angka_valid($nilai){
		return is_numeric($nilai) && (float)$nilai >= 0;
	}
	function integer_valid($nilai){
		return filter_var($nilai, FILTER_VALIDATE_INT) !== false && (int)$nilai >= 0;
	}
	function kategori_valid($config, $id){
		if(!ctype_digit((string)$id)) return false;
		$row = $config -> prepare('SELECT COUNT(*) FROM kategori WHERE id_kategori=?');
		$row -> execute(array((int)$id));
		return $row -> fetchColumn() > 0;
	}
	function barang_id_ada($config, $id){
		$row = $config -> prepare('SELECT COUNT(*) FROM barang WHERE id_barang=?');
		$row -> execute(array($id));
		return $row -> fetchColumn() > 0;
	}
	function rupiah($nilai){
		return 'Rp ' . number_format((float)$nilai, 0, ',', '.');
	}

	$view = 'fungsi/view/view.php'; // direktori fungsi select data
?>

