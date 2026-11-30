<?php 
session_start();
if(!empty($_SESSION['admin'])){
	require '../../config.php';
	if($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()){
		die('Token CSRF tidak valid.');
	}
	if(!empty($_GET['kategori'])){
		$nama= teks_bersih(isset($_POST['kategori']) ? $_POST['kategori'] : '', 100);
		$tgl= date("j F Y, G:i");
		$data[] = $nama;
		$data[] = $tgl;
		$sql = 'INSERT INTO kategori (nama_kategori,tgl_input) VALUES(?,?)';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=kategori&&success=tambah-data"</script>';
	}
	if(!empty($_GET['barang'])){
		$id = teks_bersih(isset($_POST['id']) ? $_POST['id'] : '', 50);
		$kategori = teks_bersih(isset($_POST['kategori']) ? $_POST['kategori'] : '', 20);
		$nama = teks_bersih(isset($_POST['nama']) ? $_POST['nama'] : '', 255);
		$merk = teks_bersih(isset($_POST['merk']) ? $_POST['merk'] : '', 100);
		$beli = isset($_POST['beli']) ? $_POST['beli'] : '';
		$jual = isset($_POST['jual']) ? $_POST['jual'] : '';
		$satuan = teks_bersih(isset($_POST['satuan']) ? $_POST['satuan'] : '', 50);
		$stok = isset($_POST['stok']) ? $_POST['stok'] : '';
		$tgl = teks_bersih(isset($_POST['tgl']) ? $_POST['tgl'] : '', 100);
		$id_member=$_SESSION['admin']['id_member'];

		$valid = id_barang_valid($id)
			&& kategori_valid($config, $kategori)
			&& integer_valid($beli) && integer_valid($jual) && integer_valid($stok)
			&& $nama !== '' && $merk !== '' && $satuan !== ''
			&& !barang_id_ada($config, $id);

		if(!$valid){
			echo '<script>alert("Data barang tidak valid. Periksa ID, kategori, harga, dan stok.");window.location="../../index.php?page=barang"</script>';
			return;
		}

		$data[] = $id;
		$data[] = (int)$kategori;
		$data[] = $nama;
		$data[] = $merk;
		$data[] = (float)$beli;
		$data[] = (float)$jual;
		$data[] = $satuan;
		$data[] = (int)$stok;
		$data[] = $tgl;
		$data[] = $id_member;

		$sql = 'INSERT INTO barang (id_barang,id_kategori,nama_barang,merk,harga_beli,harga_jual,satuan_barang,stok,tgl_input,id_member) 
			    VALUES (?,?,?,?,?,?,?,?,?,?) ';
		$row = $config -> prepare($sql);
		$row -> execute($data) or die(print_r($row->errorInfo(), true));

		echo '<script>window.location="../../index.php?page=barang&success=tambah-data"</script>';
	}
	if(!empty($_GET['jual'])){
		$id = $_GET['id'];
		$kasir =  $_GET['id_kasir'];
		$jumlah = '0';
		$total = '0';
		// $tgl = date("j F Y, G:i");
		
		$data1[] = $id;
		$data1[] = $kasir;
		$data1[] = $jumlah;
		$data1[] = $total;
		// $data1[] = $tgl;
		$sql1 = 'INSERT INTO penjualan (id_barang,id_member,jumlah,total) VALUES (?,?,?,?)';
		$row1 = $config -> prepare($sql1);
		$row1 -> execute($data1);
 		echo '<script>window.location="../../index.php?page=jual&success=tambah-data"</script>';
	}
}