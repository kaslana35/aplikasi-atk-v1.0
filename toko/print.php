<?php
	session_start();
	require 'config.php';
	include $view;
	$lihat = new view($config);
	$toko = $lihat -> toko();

	// R-11: semua nilai struk berasal dari session/DB, bukan dari URL
	$struk = isset($_SESSION['struk']) ? $_SESSION['struk'] : null;
	$hsl = $struk ? $lihat -> struk($struk['id_nota']) : array();
	$total = 0;
	foreach($hsl as $isi){
		$total += $isi['total'];
	}
?>
<html>
	<head>
		<title>print</title>
		<link rel="stylesheet" href="assets/css/bootstrap.css">
	</head>
	<body>
		<script>window.print();</script>
		<div class="container">
			<div class="row">
				<div class="col-sm-4"></div>
				<div class="col-sm-4">
				<?php if(!$struk): ?>
					<center><p>Tidak ada transaksi yang siap dicetak. Silakan lakukan pembayaran terlebih dahulu.</p></center>
				<?php else: ?>
					<center>
						<p><?php echo htmlspecialchars($toko['nama_toko'], ENT_QUOTES, 'UTF-8');?></p>
						<p><?php echo htmlspecialchars($toko['alamat_toko'], ENT_QUOTES, 'UTF-8');?></p>
						<p>Tanggal : <?php echo date("j F Y, G:i");?></p>
						<p>No. Nota : <?php echo htmlspecialchars($struk['id_nota'], ENT_QUOTES, 'UTF-8');?></p>
						<p>Kasir : <?php echo htmlspecialchars($struk['nm_member'], ENT_QUOTES, 'UTF-8');?></p>
					</center>
					<table class="table table-bordered" style="width:100%;">
						<tr>
							<td>No.</td>
							<td>Barang</td>
							<td>Jumlah</td>
							<td>Total</td>
						</tr>
						<?php $no=1; foreach($hsl as $isi){?>
						<tr>
							<td><?php echo $no;?></td>
							<td><?php echo htmlspecialchars($isi['nama_barang'], ENT_QUOTES, 'UTF-8');?></td>
							<td><?php echo $isi['jumlah'];?></td>
							<td><?php echo number_format($isi['total']);?></td>
						</tr>
						<?php $no++; }?>
					</table>
					<div class="pull-right">
						Total : Rp.<?php echo number_format($total);?>,-
						<br/>
						Bayar : Rp.<?php echo number_format((float)$struk['bayar']);?>,-
						<br/>
						Kembali : Rp.<?php echo number_format((float)$struk['kembali']);?>,-
					</div>
					<div class="clearfix"></div>
					<center>
						<p>Terima Kasih Telah berbelanja di toko kami !</p>
					</center>
				<?php endif; ?>
				</div>
				<div class="col-sm-4"></div>
			</div>
		</div>
	</body>
</html>
