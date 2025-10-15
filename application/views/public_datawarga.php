<?php $this->load->view('include/header_warga'); ?>

<style>
/* ===== Cetak hanya area laporan ===== */
@media print {
  body * { visibility: hidden; }
  .print-area, .print-area * { visibility: visible; }
  .print-area {
    position: absolute; left: 0; top: 0; width: 100%;
    margin: 0; padding: 0;
  }
  .no-print { display: none !important; }

  /* rapikan tabel saat print */
  table { width: 100%; border-collapse: collapse !important; }
  th, td { border: 1px solid #ccc !important; padding: 6px 8px !important; }
  .table-borderless th, .table-borderless td { border: 1px solid #ccc !important; }
}
</style>

<div class="container mt-5 print-area">
  <div class="row">
    <div class="col-md-12">

      <div class="table-data__tool no-print">
        <div class="table-data__tool-left">
          <h3 class="title-5 m-b-35">Data Warga</h3>
        </div>
        <div class="table-data__tool-right">
          <!-- GANTI: tidak lagi link ke warga/lapwarga -->
          <button type="button" class="au-btn au-btn-icon au-btn--blue au-btn--small"
                  onclick="printWarga()">
            <i class="zmdi zmdi-print"></i> Print
          </button>
        </div>
      </div>

      <!-- Judul khusus tampil saat print -->
      <h3 class="title-5 m-b-35 d-none d-print-block">Data Warga</h3>

      <div class="table-responsive m-b-40">
        <table class="table table-borderless table-data3">
          <thead>
            <tr>
              <th>NIK</th>
              <th>Nama</th>
              <th>Jenis Kelamin</th>
              <th>Tgl Lahir</th>
              <th>Alamat</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($warga as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item->nik); ?></td>
                <td><?= htmlspecialchars($item->nama); ?></td>
                <td><?= htmlspecialchars($item->jekel); ?></td>
                <td class="process">
                  <?= htmlspecialchars($item->tempat_lahir); ?>,
                  <?= date('d-m-Y', strtotime($item->tanggal_lahir)); ?>
                </td>
                <td><?= htmlspecialchars($item->alamat); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script>
function printWarga(){
  try { window.scrollTo({ top: 0, behavior: 'instant' }); } catch(e){ window.scrollTo(0,0); }
  window.print();
}
</script>

<?php $this->load->view('include/footer'); ?>
