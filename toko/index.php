<?php 
	@ob_start();
	session_start();

		 if(!empty($_SESSION['admin'])){
			require 'config.php';
			if($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()){
				die('Token CSRF tidak valid.');
			}
			include $view;
			$lihat = new view($config);
			$toko = $lihat -> toko();
			//  admin
				include 'admin/template/header.php';
				include 'admin/template/sidebar.php';
					$halaman_diizinkan = array('barang','kategori','user','jual','laporan','pengaturan');
					if(!empty($_GET['page']) && in_array($_GET['page'], $halaman_diizinkan, true)
						&& file_exists('admin/module/'.$_GET['page'].'/index.php')){
						include 'admin/module/'.$_GET['page'].'/index.php';
					}else{
						include 'admin/template/home.php';
					}
				include 'admin/template/footer.php';
			// end admin
		}else{
			echo '<script>window.location="login.php";</script>';
		}
?>

