 <!--sidebar end-->
      
      <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
      <!--main content start-->
      <?php 
		  $id = $_SESSION['admin']['id_member'];
		  $hasil = $lihat -> member_edit($id);
      ?>
      <section id="main-content">
          <section class="wrapper">
              <div class="row">
                  <div class="col-lg-12 main-chart">
						<h3>Keranjang Penjualan</h3>
						<br>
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
						<div class="col-sm-4">
							<div class="panel panel-primary">
								<div class="panel-heading">
									<h4><i class="fa fa-search"></i> Cari Barang</h4>
								</div>
								<div class="panel-body">
									<input type="text" id="cari" class="form-control" name="cari" placeholder="Masukan : Kode / Nama Barang  [ENTER]">
								</div>
							</div>
						</div>
						<div class="col-sm-8">
							<div class="panel panel-primary">
								<div class="panel-heading">
									<h4><i class="fa fa-list"></i> Hasil Pencarian</h4>
								</div>
								<div class="panel-body">
									<div id="hasil_cari"></div>
									<div id="tunggu"></div>
									
								</div>
							</div>
						</div>
						

						<div class="col-sm-12">
							<div class="panel panel-primary">
								<div class="panel-heading">
									<h4><i class="fa fa-shopping-cart"></i> KASIR
									<a class="btn btn-danger pull-right" style="margin-top:-0.5pc;" href="fungsi/hapus/hapus.php?penjualan=jual">
										<b>RESET KERANJANG</b></a>
									</h4>
								</div>
								<div class="panel-body">
									<div id="keranjang">
										<table class="table table-bordered">
											<tr>
												<td><b>Tanggal</b></td>
												<td><input type="text" readonly="readonly" class="form-control" value="<?php echo date("j F Y, G:i");?>" name="tgl"></td>
											</tr>
										</table>
										<table class="table table-bordered" id="example1">
											<thead>
												<tr>
													<td> No</td>
													<td> Nama Barang</td>
													<td style="width:10%;"> Jumlah</td>
													<td style="width:20%;"> Total</td>
													<td> Kasir</td>
													<td> Aksi</td>
												</tr>
											</thead>
											<tbody>
												<?php $total_bayar=0; $no=1; $hasil_penjualan = $lihat -> penjualan();?>
												<?php foreach($hasil_penjualan  as $isi){;?>
												<tr>
													<td><?php echo $no;?></td>
													<td><?php echo htmlspecialchars($isi['nama_barang'], ENT_QUOTES, 'UTF-8');?></td>
													<td>
														<form method="POST" action="fungsi/edit/edit.php?jual=jual">
															<?php echo csrf_input(); ?>
															<input type="number" name="jumlah" value="<?php echo $isi['jumlah'];?>" class="form-control">
															<input type="hidden" name="id" value="<?php echo $isi['id_penjualan'];?>" class="form-control">
															<input type="hidden" name="id_barang" value="<?php echo $isi['id_barang'];?>" class="form-control">
													</td>
													<td>Rp.<?php echo number_format($isi['total']);?>,-</td>
													<td><?php echo htmlspecialchars($isi['nm_member'], ENT_QUOTES, 'UTF-8');?></td>
													<td>
															<button type="submit" class="btn btn-warning">Update</button>
														</form>
														<a href="fungsi/hapus/hapus.php?jual=jual&id=<?php echo $isi['id_penjualan'];?>&brg=<?php echo $isi['id_barang'];?>
														&jml=<?php echo $isi['jumlah']; ?>"  class="btn btn-danger"><i class="fa fa-times"></i>
														</a>
													</td>
												</tr>
												<?php $no++; $total_bayar += $isi['total'];}?>
											</tbody>
									</table>
									<br/>
									<div id="kasirnya">
										<table class="table table-stripped">
											<?php
											$total = 0;
											$bayar = 0;
											$hitung = 0;
											// proses bayar dan ke nota
											if(isset($_GET['nota']) && $_GET['nota'] === 'yes') {
												$bayar = isset($_POST['bayar']) ? (float)$_POST['bayar'] : 0;
												$jumlah_dipilih = count($hasil_penjualan);
												foreach($hasil_penjualan as $isi){
													$total += (float)$isi['total'];
												}
												$hitung = $bayar - $total;
												if($bayar > 0 && $bayar >= $total && $jumlah_dipilih > 0)
												{
													$tgl = date('j F Y');
													$periode = date('m-Y');
													$sql = "SELECT max(id_nota) AS last FROM nota WHERE tanggal_input LIKE ?";
													$row = $config->prepare($sql);
													$row->execute(array($tgl.'%'));
													$hasil = $row->fetch();
													$date = date('Y-m-d');
													$lastNoUrut = (int)substr((string)$hasil['last'], 13, 4);
													$nextNoUrut = $lastNoUrut + 1;
													$nextNoTransaksi = 'TAA'.$date.sprintf('%04d', $nextNoUrut);

													$config->beginTransaction();
													try{
														$d = array($nextNoTransaksi, $hasil_penjualan[0]['id_member'], 0, $tgl, $periode);
														$sql = "INSERT INTO nota (id_nota,id_member,total,tanggal_input,periode) VALUES(?,?,?,?,?)";
														$row = $config->prepare($sql);
														if(!$row->execute($d)){
															throw new Exception('Gagal menyimpan nota');
														}
														$sql = "INSERT INTO detail_nota (id_barang,id_nota,jumlah,total) VALUES(?,?,?,?)";
														$row = $config->prepare($sql);
														for($x=0; $x<$jumlah_dipilih; $x++){
															$item = $hasil_penjualan[$x];
															$e = array($item['id_barang'], $nextNoTransaksi, $item['jumlah'], $item['total']);
															if(!$row->execute($e)){
																throw new Exception('Gagal menyimpan detail nota');
															}
														}
														$config->commit();
														// R-11: data struk disimpan di session, tidak dikirim lewat URL
														$_SESSION['struk'] = array(
															'id_nota' => $nextNoTransaksi,
															'nm_member' => $_SESSION['admin']['nm_member'],
															'bayar' => $bayar,
															'kembali' => $hitung
														);
														echo '<script>alert("Belanjaan Berhasil Di Bayar !");</script>';
													}catch(Exception $e){
														if($config->inTransaction()){
															$config->rollBack();
														}
														error_log($e->getMessage());
														echo '<script>alert("Transaksi gagal, silakan coba lagi.");</script>';
													}
												}else{
													echo '<script>alert("Uang Kurang ! Rp.'.($total - $bayar).'");</script>';
												}
											}
											?>
											<form method="POST" action="index.php?page=jual&nota=yes#kasirnya">
												<?php echo csrf_input(); ?>

												<?php foreach($hasil_penjualan as $isi){;?>
													<input type="hidden" name="id_barang[]" value="<?php echo $isi['id_barang'];?>">
													<input type="hidden" name="id_member[]" value="<?php echo $isi['id_member'];?>">
													<input type="hidden" name="jumlah[]" value="<?php echo $isi['jumlah'];?>">
													<input type="hidden" name="total1[]" value="<?php echo $isi['total'];?>">
												<?php $no++; }?>
												<input type="hidden" name="periode" value="<?php echo date('m-Y');?>">
												<input type="hidden" name="tanggal" value="<?php echo date("j F Y");?>" >

												<tr>
													<td>Total Semua  </td>
													<td><input type="text" class="form-control" name="total" value="<?php echo $total_bayar;?>" readonly></td>
												
													<td>Bayar  </td>
													<td><input type="text" class="form-control" name="bayar" value="<?php echo $bayar;?>"></td>
													<td><button class="btn btn-success"><i class="fa fa-shopping-cart"></i> Bayar</button>
													<?php if(isset($_GET['nota']) && $_GET['nota'] === 'yes') {?>
													 <a class="btn btn-danger" href="fungsi/hapus/hapus.php?penjualan=jual">
														<b>RESET</b></a><?php }?></td>
												</tr>
											</form>
											<tr>
												<td>Kembali</td>
												<td><input type="text" class="form-control" value="<?php echo $hitung;?>"></td>
												<td></td>
												<td>
													<a href="print.php" target="_blank">
													<button class="btn btn-default">
														<i class="fa fa-print"></i> Print Untuk Bukti Pembayaran
													</button></a>
												</td>

											</tr>
										</table>
										<br/>
										<br/>
									</div>
								</div>
							</div>
						</div>
				  </div>
              </div>
          </section>
      </section>
	

<script>
// AJAX call for autocomplete
$.ajaxSetup({ headers: { 'X-CSRF-Token': '<?php echo csrf_token(); ?>' } });
$(document).ready(function(){
	$("#cari").change(function(){
		$.ajax({
		type: "POST",
		url: "fungsi/edit/edit.php?cari_barang=yes",
		data:'keyword='+$(this).val(),
		beforeSend: function(){
            $("#hasil_cari").hide();
			$("#tunggu").html('<p style="color:green"><blink>tunggu sebentar</blink></p>');
		},
          success: function(html){
			$("#tunggu").html('');
            $("#hasil_cari").show();
            $("#hasil_cari").html(html);
		}
	});
	});
});
//To select country name
</script>