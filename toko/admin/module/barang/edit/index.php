 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
<?php 
	$id = $_GET['barang'];
	$hasil = $lihat -> barang_edit($id);
?>
      <section id="main-content">
          <section class="wrapper">

              <div class="row">
                  <div class="col-lg-12 main-chart">
					  	<a href="index.php?page=barang"><button class="btn btn-primary"><i class="fa fa-angle-left"></i> Balik </button></a>
						<h3>Details Barang</h3>
						<?php if(isset($_GET['success'])){?>
						<div class="alert alert-success">
							<p>Edit Data Berhasil !</p>
						</div>
						<?php }?>
						<?php if(isset($_GET['remove'])){?>
						<div class="alert alert-danger">
							<p>Hapus Data Berhasil !</p>
						</div>
						<?php }?>
						<table class="table table-striped">
							<form action="fungsi/edit/edit.php?barang=edit" method="POST">
								<?php echo csrf_input(); ?>
								<tr>
									<td>ID Barang</td>
									<td><input type="text" readonly="readonly" class="form-control" value="<?php echo htmlspecialchars($hasil['id_barang'], ENT_QUOTES, 'UTF-8');?>" name="id"></td>
								</tr>
								<tr>
									<td>Kategori</td>
									<td>
									<select name="kategori" class="form-control">
										<option value="<?php echo htmlspecialchars($hasil['id_kategori'], ENT_QUOTES, 'UTF-8');?>"><?php echo htmlspecialchars($hasil['nama_kategori'], ENT_QUOTES, 'UTF-8');?></option>
										<option value="#">Pilih Kategori</option>
										<?php  $kat = $lihat -> kategori(); foreach($kat as $isi){ 	?>
										<option value="<?php echo htmlspecialchars($isi['id_kategori'], ENT_QUOTES, 'UTF-8');?>"><?php echo htmlspecialchars($isi['nama_kategori'], ENT_QUOTES, 'UTF-8');?></option>
										<?php }?>
									</select>
									</td>
								</tr>
								<tr>
									<td>Nama Barang</td>
									<td><input type="text" class="form-control" value="<?php echo htmlspecialchars($hasil['nama_barang'], ENT_QUOTES, 'UTF-8');?>" name="nama"></td>
								</tr>
								<tr>
									<td>Merk Barang</td>
									<td><input type="text" class="form-control" value="<?php echo htmlspecialchars($hasil['merk'], ENT_QUOTES, 'UTF-8');?>" name="merk"></td>
								</tr>
								<tr>
									<td>Harga Beli</td>
									<td><input type="text" inputmode="numeric" pattern="[0-9]+" required class="form-control angka-saja" value="<?php echo htmlspecialchars($hasil['harga_beli'], ENT_QUOTES, 'UTF-8');?>" name="beli"></td>
								</tr>
								<tr>
									<td>Harga Jual</td>
									<td><input type="text" inputmode="numeric" pattern="[0-9]+" required class="form-control angka-saja" value="<?php echo htmlspecialchars($hasil['harga_jual'], ENT_QUOTES, 'UTF-8');?>" name="jual"></td>
								</tr>
								<tr>
									<td>Satuan Barang</td>
									<td>
										<select name="satuan" class="form-control">
											<option value="<?php echo htmlspecialchars($hasil['satuan_barang'], ENT_QUOTES, 'UTF-8');?>"><?php echo htmlspecialchars($hasil['satuan_barang'], ENT_QUOTES, 'UTF-8');?></option>
											<option value="#">Pilih Satuan</option>
											<option value="PCS">PCS</option>
										</select>
									</td>
								</tr>
								<tr>
									<td>Stok</td>
									<td><input type="text" inputmode="numeric" pattern="[0-9]+" required class="form-control angka-saja" value="<?php echo htmlspecialchars($hasil['stok'], ENT_QUOTES, 'UTF-8');?>" name="stok"></td>
								</tr>
								<tr>
									<td>Tanggal Update</td>
									<td><input type="text" readonly="readonly" class="form-control" value="<?php echo  date("j F Y, G:i");?>" name="tgl"></td>
								</tr>
								<tr>
									<td></td>
									<td><button class="btn btn-primary"><i class="fa fa-edit"></i> Update Data</button></td>
								</tr>
							</form>
						</table>
						<div class="clearfix" style="padding-top:16%;"></div>
				  </div>
              </div>
          </section>
      </section>
<script>
$(function(){
	$('.angka-saja').on('input', function(){
		$(this).val($(this).val().replace(/[^0-9]/g, ''));
	});
});
</script>
