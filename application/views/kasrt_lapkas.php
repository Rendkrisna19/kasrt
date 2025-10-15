<?php $this->load->view('include/header_warga'); ?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="table-data__tool">
                <h3 class="title-5 m-b-35">Laporan Data Kas</h3>
                <div class="table-data__tool-right">
                    <a href="#" onclick="window.print()" class="au-btn au-btn-icon au-btn--blue au-btn--small" data-toggle="top">
                        <i class="zmdi zmdi-print"></i>print</a>
                </div>
            </div>
            <div class="table-responsive m-b-40">
                <table class="table table-borderless table-data3">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kas as $kas) { ?>
                            <tr>
                                <td><?= $kas->idKas; ?></td>
                                <td><?= $kas->keterangan; ?></td>
                                <td><?= date('d-m-Y', strtotime($kas->tanggal)); ?></td>
                                <td><?= $kas->jenis; ?></td>
                                <td class="process">Rp <?= rupiah($kas->jumlah); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <thead>
                        <?php
                        $sum_masuk = 0;
                        foreach ($masuk as $total_masuk) {
                            $sum_masuk += $total_masuk->total;
                        }
                        $sum_keluar = 0;
                        foreach ($keluar as $total_keluar) {
                            $sum_keluar += $total_keluar->total;
                        }
                        $saldo = $sum_masuk - $sum_keluar;
                        ?>
                        <tr>
                            <th colspan="4" scope="col">TOTAL <small>(Saldo)</small></th>
                            <th scope="col">Rp <?= rupiah($saldo); ?></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('include/footer'); ?> 