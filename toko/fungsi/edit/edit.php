<?php 
session_start();
if(!empty($_SESSION['admin'])){
	require '../../config.php';
	if($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()){
		die('Token CSRF tidak valid.');
	}
	if(!empty($_GET['pengaturan'])){
		$nama= htmlentities($_POST['namatoko']);
		$alamat = htmlentities($_POST['alamat']);
		$kontak = htmlentities($_POST['kontak']);
		$pemilik = htmlentities($_POST['pemilik']);
		$id = '1';
		$id_member=$_SESSION['admin']['id_member'];
		
		$data[] = $nama;
		$data[] = $alamat;
		$data[] = $kontak;
		$data[] = $pemilik;
		$data[] = $id_member;
		$data[] = $id;
		$sql = 'UPDATE toko SET nama_toko=?, alamat_toko=?, tlp=?, nama_pemilik=?,id_member=? WHERE id_toko = ?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=pengaturan&success=edit-data"</script>';
	}

	if(!empty($_GET['kategori'])){
		$nama= teks_bersih(isset($_POST['kategori']) ? $_POST['kategori'] : '', 100);
		$id= (int)(isset($_POST['id']) ? $_POST['id'] : 0);
		$data[] = $nama;
		$data[] = $id;
		$sql = 'UPDATE kategori SET  nama_kategori=? WHERE id_kategori=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=kategori&uid='.$id.'&success-edit=edit-data"</script>';
	}

	if(!empty($_GET['stok'])){
		$restok = isset($_POST['restok']) ? $_POST['restok'] : '';
		$id = teks_bersih(isset($_POST['id']) ? $_POST['id'] : '', 50);
		if(!integer_valid($restok) || !barang_id_ada($config, $id)){
			echo '<script>alert("Jumlah restok tidak valid.");window.location="../../index.php?page=barang"</script>';
			return;
		}
		$restok = (int)$restok;
		$dataS[] = $id;
		$sqlS = 'select*from barang WHERE id_barang=?';
		$rowS = $config -> prepare($sqlS);
		$rowS -> execute($dataS);
		$hasil = $rowS -> fetch();
		
		$stok = $restok + $hasil['stok'];
		
		$data[] = $stok;
		$data[] = $id;
		$sql = 'UPDATE barang SET stok=? WHERE id_barang=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=barang&success-stok=stok-data"</script>';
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
			&& barang_id_ada($config, $id)
			&& kategori_valid($config, $kategori)
			&& integer_valid($beli) && integer_valid($jual) && integer_valid($stok)
			&& $nama !== '' && $merk !== '' && $satuan !== '';

		if(!$valid){
			echo '<script>alert("Data barang tidak valid. Periksa ID, kategori, harga, dan stok.");window.location="../../index.php?page=barang"</script>';
			return;
		}

		$data[] = (int)$kategori;
		$data[] = $nama;
		$data[] = $merk;
		$data[] = (float)$beli;
		$data[] = (float)$jual;
		$data[] = $satuan;
		$data[] = (int)$stok;
		$data[] = $tgl;
		$data[] = $id_member;
		$data[] = $id;

		$sql = 'UPDATE barang SET id_kategori=?, nama_barang=?, merk=?, 
				harga_beli=?, harga_jual=?, satuan_barang=?, stok=?, tgl_update=?, id_member=?  WHERE id_barang=?';
		$row = $config -> prepare($sql);
		$row -> execute($data) or die(print_r($row->errorInfo(), true));
		echo '<script>window.location="../../index.php?page=barang/edit&barang='.$id.'&success=edit-data"</script>';
	}

	if(!empty($_GET['gambar'])){
		$id = (int)$_POST['id'];
		set_time_limit(0);
		$allowedImageType = array("image/gif", "image/jpeg", "image/png", "image/webp");
		$allowedExtension = array("gif", "jpg", "jpeg", "png", "webp");
		$gagal = '<script>alert("Ganti foto gagal, silakan pilih file gambar yang valid.");window.location="../../index.php?page=user&error=foto"</script>';

		if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
			echo $gagal;
		} elseif ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
			echo $gagal;
		} elseif (round($_FILES['foto']["size"] / 1024) > 4096) {
			echo '<script>alert("Ukuran foto maksimal 4 MB.");window.location="../../index.php?page=user&error=foto"</script>';
		}else{
			// R-04: validasi MIME dari isi file, bukan dari $_FILES['type'] yang dikirim klien
			$mime = function_exists('mime_content_type') ? mime_content_type($_FILES['foto']['tmp_name']) : '';
			$ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
			if(!in_array($mime, $allowedImageType, true) || !in_array($ekstensi, $allowedExtension, true)
				|| @getimagesize($_FILES['foto']['tmp_name']) === false){
				echo $gagal;
			}else{
				$target_path = '../../assets/img/user/';
				do {
					$nama_foto = bin2hex(random_bytes(12)).'.'.$ekstensi;
				} while (file_exists($target_path.$nama_foto));
				if(move_uploaded_file($_FILES['foto']['tmp_name'], $target_path.$nama_foto)){
					// hapus foto lama hanya kalau file memang ada (batasi ke nama file)
					$foto2 = basename($_POST['foto2']);
					if($foto2 !== '' && file_exists($target_path.$foto2)){
						unlink($target_path.$foto2);
					}
					$data = array($nama_foto, $id);
					$sql = 'UPDATE member SET gambar=?  WHERE member.id_member=?';
					$row = $config -> prepare($sql);
					$row -> execute($data);
					echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
				}else{
					echo $gagal;
				}
			}
		}
	}

	if(!empty($_GET['profil'])){
		$id = htmlentities($_POST['id']);
		$nama = htmlentities($_POST['nama']);
		$alamat = htmlentities($_POST['alamat']);
		$tlp = htmlentities($_POST['tlp']);
		$email = htmlentities($_POST['email']);
		$nik = htmlentities($_POST['nik']);
		
		$data[] = $nama;
		$data[] = $alamat;
		$data[] = $tlp;
		$data[] = $email;
		$data[] = $nik;
		$data[] = $id;
		$sql = 'UPDATE member SET nm_member=?,alamat_member=?,telepon=?,email=?,NIK=? WHERE id_member=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
	}
	if(!empty($_GET['pass'])){
		$id = htmlentities($_POST['id']);
		$user = htmlentities($_POST['user']);
		$pass = $_POST['pass'];
		
		$data[] = $user;
		$data[] = password_hash($pass, PASSWORD_DEFAULT);
		$data[] = $id;
		$sql = 'UPDATE login SET user=?,pass=? WHERE id_member=?';
		$row = $config -> prepare($sql);
		$row -> execute($data);
		echo '<script>window.location="../../index.php?page=user&success=edit-data"</script>';
	}

	if(!empty($_GET['jual'])){
		$id = htmlentities($_POST['id']);
		$id_barang = htmlentities($_POST['id_barang']);
		$jumlah = (int)$_POST['jumlah'];
		
		$sql_tampil = "select *from barang where barang.id_barang=?";
		$row_tampil = $config -> prepare($sql_tampil);
		$row_tampil -> execute(array($id_barang));
		$hasil = $row_tampil -> fetch();

		if($hasil && $jumlah > 0 && $hasil['stok'] >= $jumlah)
		{
			$jual = $hasil['harga_jual'];
			$total = $jual * $jumlah;
			$data1[] = $jumlah;
			$data1[] = $total;
			$data1[] = $id;
			$sql1 = 'UPDATE penjualan SET jumlah=?,total=? WHERE id_penjualan=?';
			$row1 = $config -> prepare($sql1);
			$row1 -> execute($data1);
			echo '<script>window.location="../../index.php?page=jual#keranjang"</script>';
		}else{
			echo '<script>alert("Keranjang Melebihi Stok Barang Anda !");
					window.location="../../index.php?page=jual#keranjang"</script>';
		}
		
	}

	if(!empty($_GET['cari_barang'])){
		$cari = trim(strip_tags($_POST['keyword']));
		if($cari == '')
		{

		}else{
			$sql = "select barang.*, kategori.id_kategori, kategori.nama_kategori
					from barang inner join kategori on barang.id_kategori = kategori.id_kategori
					where barang.id_barang like '%$cari%' or barang.nama_barang like '%$cari%' or barang.merk like '%$cari%'";
			$row = $config -> prepare($sql);
			$row -> execute();
			$hasil1= $row -> fetchAll();
	?>
		<table class="table table-stripped" width="100%" id="example2">
			<tr>
				<th>ID Barang</th>
				<th>Nama Barang</th>
				<th>Merk</th>
				<th>Harga Jual</th>
				<th>Aksi</th>
			</tr>
		<?php foreach($hasil1 as $hasil){?>
			<tr>
				<td><?php echo $hasil['id_barang'];?></td>
				<td><?php echo $hasil['nama_barang'];?></td>
				<td><?php echo $hasil['merk'];?></td>
				<td><?php echo $hasil['harga_jual'];?></td>
				<td>
				<a href="fungsi/tambah/tambah.php?jual=jual&id=<?php echo $hasil['id_barang'];?>&id_kasir=<?php echo $_SESSION['admin']['id_member'];?>" 
					class="btn btn-success">
					<i class="fa fa-shopping-cart"></i></a></td>
			</tr>
		<?php }?>
		</table>
<?php	
		}
	}
}
