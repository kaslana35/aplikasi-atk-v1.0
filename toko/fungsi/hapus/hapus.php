<?php
session_start();
if(!empty($_SESSION['admin'])){
	require '../../config.php';

	// Semua aksi hapus harus POST dan membawa token CSRF
	if($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()){
		die('Token CSRF tidak valid.');
	}

	if(!empty($_POST['kategori'])){
		$id = (int)$_POST['id'];
		$data[] = $id;
		$sql = 'DELETE FROM kategori WHERE id_kategori=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=kategori&&remove=hapus-data"</script>';
	}elseif(!empty($_POST['barang'])){
		$id = $_POST['id'];
		$data[] = $id;
		$sql = 'DELETE FROM barang WHERE id_barang=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=barang&&remove=hapus-data"</script>';
	}elseif(!empty($_POST['jual'])){
		// Stok baru dikurangi trigger saat checkout (detail_nota), bukan saat masuk keranjang,
		// jadi menghapus item keranjang tidak boleh menambah stok.
		$id = (int)$_POST['id'];
		$data[] = $id;
		$sql = 'DELETE FROM penjualan WHERE id_penjualan=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=jual"</script>';
	}elseif(!empty($_POST['penjualan'])){
		// Reset keranjang: nota sudah dibuat di proses bayar, cukup hapus isi keranjang.
		$sql = 'DELETE FROM penjualan';
		$row = $config -> prepare($sql);
		$row -> execute();
		echo '<script>window.location="../../index.php?page=jual"</script>';
	}elseif(!empty($_POST['laporan'])){
		$sql = 'DELETE FROM nota';
		$row = $config -> prepare($sql);
		$row -> execute();
		echo '<script>window.location="../../index.php?page=laporan&remove=hapus"</script>';
	}
}
