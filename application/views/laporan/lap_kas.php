<!DOCTYPE html>
<html>
<head>
	<base href="<?= base_url();?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">
    <!-- Title Page-->
    <title>SIK RT 002 - <?= $judul;?></title>
	<link rel="shortcut icon" type="image/png" href="<?= base_url();?>assets/favicon.png">
    <!-- Fontfaces CSS-->
    <link href="<?= base_url();?>assets/css/font-face.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <!-- Bootstrap CSS-->
    <link href="<?= base_url();?>assets/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <!-- Vendor CSS-->
    <link href="<?= base_url();?>assets/vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="<?= base_url();?>assets/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">
    <!-- Main CSS-->
    <link href="<?= base_url();?>assets/css/theme.css" rel="stylesheet" media="all">
</head>
<body onload="print()">
<style>
.laporan-header{ text-align:center; margin-bottom:20px; }
.laporan-header h3,.laporan-header h4,.laporan-header h5{ margin:0; padding:0; }
.table td.text-right,.table th.text-right{ text-align:right; }
</style>

<div class="laporan-header">
    <h3>KAS RT</h3>
    <h5>Desa Sei Baru Tewu</h5>
    <h5>Kab.Pulang Pisau, Kec.Maliku</h5>
    <h4 style="margin-top:10px;">LAPORAN DATA KAS RT</h4>
</div>
<hr>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
            <th>keterangan</th>
            <th>tanggal</th>
            <th>jenis</th>
            <th class="text-right">jumlah</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$no = 1;
		foreach ($kas as $row): ?>
		<tr>
            <td><?= $no++;?></td>
            <td><?= htmlspecialchars($row->keterangan, ENT_QUOTES, 'UTF-8');?></td>
            <td><?= date('d-m-Y', strtotime($row->tanggal));?></td>
            <td><?= htmlspecialchars($row->jenis, ENT_QUOTES, 'UTF-8');?></td>
            <td class="text-right">Rp <?= rupiah((int)$row->jumlah);?></td>
        </tr>
		<?php endforeach; ?>
    </tbody>
    <thead>
	<?php
		$sum_masuk = 0;
		foreach ($masuk as $total_masuk){ $sum_masuk += (int)$total_masuk->total; }
		$sum_keluar = 0;
		foreach ($keluar as $total_keluar){ $sum_keluar += (int)$total_keluar->total; }
		$saldo = $sum_masuk - $sum_keluar;
	?>
		<tr>
			<th colspan="4" scope="col">TOTAL <small>(Saldo)</small></th>
			<th scope="col" class="text-right">Rp <?= rupiah($saldo);?></th>
		</tr>
	</thead>
</table>

</body>
</html>
