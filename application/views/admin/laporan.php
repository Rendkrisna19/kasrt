<!-- PAGE CONTENT-->
<div class="page-content--bgf7">
    <!-- DATA TABLE-->
    <section class="p-t-60">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <div class="table-data__tool">
                        <h3 class="title-5 m-b-35">laporan data kas</h3>
                        <div class="table-data__tool-right">
                            <a href="<?= base_url(); ?>KasRT/lapkas" class="au-btn au-btn-icon au-btn--blue au-btn--small">
                                <i class="zmdi zmdi-print"></i>print
                            </a>
                        </div>
                    </div>

                    <!-- DATA TABLE-->
                    <div class="table-responsive m-b-40">
                        <table class="table table-borderless table-data3">
                            <thead>
                                <tr>
                                    <th>nomor</th>
                                    <th>tanggal</th>
                                    <th>keterangan</th>
                                    <th>debit</th>
                                    <th>kredit</th>
                                    <th>saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $running_saldo = 0;
                                $no = 1; // <-- nomor urut baris
                                foreach ($kas as $row): 
                                    // logika debit / kredit
                                    $isMasuk = (isset($row->jenis) && strtolower($row->jenis) === 'masuk');
                                    $debit   = $isMasuk ? (int)$row->jumlah : 0;
                                    $kredit  = $isMasuk ? 0 : (int)$row->jumlah;

                                    // update saldo berjalan
                                    $running_saldo += ($debit - $kredit);
                                ?>
                                <tr>
                                    <!-- nomor urut 1,2,3,... -->
                                    <td><?= $no++; ?></td>

                                    <td><?= date('d-m-Y', strtotime($row->tanggal)); ?></td>
                                    <td><?= htmlspecialchars($row->keterangan, ENT_QUOTES, 'UTF-8'); ?></td>

                                    <!-- Debit -->
                                    <td><?= $debit > 0 ? 'Rp ' . rupiah($debit) : '-'; ?></td>

                                    <!-- Kredit -->
                                    <td><?= $kredit > 0 ? 'Rp ' . rupiah($kredit) : '-'; ?></td>

                                    <!-- Saldo -->
                                    <td>Rp <?= rupiah($running_saldo); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <thead>
                                <tr>
                                    <th colspan="5" scope="col" style="text-align:right">TOTAL <small>(Saldo)</small></th>
                                    <th scope="col">Rp <?= rupiah($running_saldo); ?></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- END DATA TABLE-->

                </div>
            </div>
        </div>
    </section>
    <!-- END DATA TABLE-->
</div>
