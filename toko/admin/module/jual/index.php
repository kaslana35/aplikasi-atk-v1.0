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
									<form method="POST" action="fungsi/hapus/hapus.php" style="display:inline">
											<?php echo csrf_input(); ?>
											<input type="hidden" name="penjualan" value="jual">
											<button class="btn btn-danger pull-right" style="margin-top:-0.5pc;"><b>RESET KERANJANG</b></button>
										</form>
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
													<td><?php echo rupiah($isi['total']); ?></td>
													<td><?php echo htmlspecialchars($isi['nm_member'], ENT_QUOTES, 'UTF-8');?></td>
													<td>
															<button type="submit" class="btn btn-warning">Update</button>
														</form>
														<form method="POST" action="fungsi/hapus/hapus.php" style="display:inline" onsubmit="return confirm('Hapus barang dari keranjang ?');">
															<?php echo csrf_input(); ?>
															<input type="hidden" name="jual" value="jual">
															<input type="hidden" name="id" value="<?php echo htmlspecialchars($isi['id_penjualan'], ENT_QUOTES, 'UTF-8');?>">
															<button class="btn btn-danger"><i class="fa fa-times"></i></button>
														</form>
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
											// proses bayar dan ke nota (R-09/R-10)
											if(isset($_GET['nota']) && $_GET['nota'] === 'yes') {
												require 'fungsi/checkout.php';
												$bayar_mentah = isset($_POST['bayar']) ? $_POST['bayar'] : '';
												$checkout = proses_checkout($config, $hasil_penjualan, $bayar_mentah);
												$total = $checkout['total'];
												$bayar = $checkout['bayar'];
												$hitung = $checkout['kembali'];
												if($checkout['success']){
													// R-11: data struk disimpan di session, tidak dikirim lewat URL
													$_SESSION['struk'] = array(
														'id_nota' => $checkout['id_nota'],
														'nm_member' => $_SESSION['admin']['nm_member'],
														'bayar' => $bayar,
														'kembali' => $hitung
													);
												}
												echo '<script>alert('.json_encode($checkout['message']).');</script>';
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
													<td><input type="number" min="0" step="1" required class="form-control" name="bayar" value="<?php echo $bayar;?>"></td>
													<td><button class="btn btn-success"><i class="fa fa-shopping-cart"></i> Bayar</button>
													</td>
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
		data:{keyword:$(this).val(), csrf_token:'<?php echo csrf_token(); ?>'},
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