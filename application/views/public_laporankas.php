<?php $this->load->view('include/header_warga'); ?>

<style>
/* angka rata kanan, tanggal nowrap di desktop */
.text-right{ text-align:right!important; }
.text-center{ text-align:center!important; }
.text-nowrap{ white-space:nowrap!important; }

/* baris total seperti gambar */
.table tfoot .total-row th,
.table tfoot .total-row td{
  background:#333;        /* strip gelap */
  color:#fff;             /* teks putih */
  border-color:#333;      /* menyatu */
  font-weight:700;        /* tebal */
  vertical-align:middle;
  padding:12px 16px;
}

/* print hanya area laporan */
@media print{
  body *{ visibility:hidden; }
  .print-area, .print-area *{ visibility:visible; }
  .print-area{ position:absolute; left:0; top:0; width:100%; margin:0; padding:0; }
  .no-print{ display:none!important; }

  .table{ width:100%; border-collapse:collapse!important; }
  .table th,.table td{ border:1px solid #ccc!important; padding:6px 8px!important; }
  .table-borderless th,.table-borderless td{ border:1px solid #ccc!important; }
  .table-responsive{ overflow:visible!important; }
}
</style>

<div class="container mt-5 print-area">
  <div class="row">
    <div class="col-md-12">

      <div class="table-data__tool no-print d-flex justify-content-between align-items-center">
        <h3 class="title-5 m-b-35 mb-0">Laporan Data Kas</h3>
        <button type="button" class="au-btn au-btn-icon au-btn--blue au-btn--small" onclick="printReport()">
          <i class="zmdi zmdi-print"></i> PRINT
        </button>
      </div>

      <!-- judul khusus saat print -->
      <h3 class="title-5 m-b-35 d-none d-print-block">Laporan Data Kas</h3>

      <div class="table-responsive m-b-40">
        <table class="table table-borderless table-data3 mb-0">
          <thead>
            <tr>
              <th style="width:80px;">Nomor</th>
              <th class="text-nowrap" style="width:140px;">Tanggal</th>
              <th>Keterangan</th>
              <th class="text-right" style="width:160px;">Debit</th>
              <th class="text-right" style="width:160px;">Kredit</th>
              <th class="text-right" style="width:180px;">Saldo</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $running = 0; $no = 1;
              if (!empty($kas)):
                foreach ($kas as $row):
                  $jenis  = strtolower($row->jenis ?? '');
                  $jumlah = (int)($row->jumlah ?? 0);
                  $debit  = ($jenis === 'masuk')  ? $jumlah : 0;
                  $kredit = ($jenis === 'keluar') ? $jumlah : 0;
                  $running += ($debit - $kredit);
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td class="text-nowrap"><?= date('d-m-Y', strtotime($row->tanggal)); ?></td>
                <td><?= htmlspecialchars($row->keterangan, ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-right"><?= $debit  ? 'Rp '.rupiah($debit)  : '-' ?></td>
                <td class="text-right"><?= $kredit ? 'Rp '.rupiah($kredit) : '-' ?></td>
                <td class="text-right">Rp <?= rupiah($running); ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
            <?php endif; ?>
          </tbody>

          <!-- FOOTER TOTAL: strip gelap penuh, label tengah, angka kanan -->
          <tfoot>
            <tr class="total-row">
              <!-- kolom 1–5 digabung untuk label di tengah -->
              <th colspan="5" class="text-center">TOTAL (Saldo)</th>
              <!-- kolom terakhir untuk angka, rata kanan -->
              <th class="text-right">Rp <?= rupiah($running); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>

    </div>
  </div>
</div>

<script>
function printReport(){
  try{ window.scrollTo({top:0,behavior:'instant'}); }catch(e){ window.scrollTo(0,0); }
  window.print();
}
</script>

<?php $this->load->view('include/footer'); ?>
