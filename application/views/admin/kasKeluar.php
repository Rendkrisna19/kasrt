<!-- PAGE CONTENT-->
<div class="page-content--bgf7">
  <!-- DATA TABLE-->
  <section class="p-t-60">
    <div class="container">
      <div class="row">
        <div class="col-md-12">

          <div class="table-data__tool">
            <div class="table-data__tool-left">
              <h3 class="title-5 m-b-35">Data Kas Keluar</h3>
            </div>
            <div class="table-data__tool-right">
              <button class="au-btn au-btn-icon au-btn--green au-btn--small"
                      data-toggle="modal" data-target="#addKasKeluarModal">
                <i class="zmdi zmdi-plus"></i> Pengeluaran
              </button>
            </div>
          </div>

          <!-- DATA TABLE-->
          <div class="table-responsive m-b-40">
            <table class="table table-borderless table-data3">
              <thead>
                <tr>
                  <th>Nomor</th>
                  <th>Keterangan</th>
                  <th>Tanggal</th>
                  <th>Jumlah</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php
                // Nomor urut baris (tanpa pagination)
                $no = 1;

                // Jika pakai pagination:
                // $start = (int)$this->uri->segment(3, 0);
                // $no = $start + 1;

                foreach ($keluar as $kel): ?>
                  <tr id="row-<?= (int)$kel->idKas; ?>">
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($kel->keterangan, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= date('d-m-Y', strtotime($kel->tanggal)); ?></td>
                    <td class="process">Rp <?= rupiah((int)$kel->jumlah); ?></td>
                    <td>
                      <div class="table-data-feature">
                        <!-- Edit -->
                        <button class="item"
                                data-toggle="modal"
                                data-target="#editKasModal<?= (int)$kel->idKas; ?>"
                                title="Edit">
                          <i class="zmdi zmdi-edit"></i>
                        </button>

                        <!-- Delete -> buka modal konfirmasi -->
                        <button type="button"
                                class="item btn-delete"
                                title="Delete"
                                data-toggle="modal"
                                data-target="#deleteKasModal"
                                data-id="<?= (int)$kel->idKas; ?>"
                                data-url="<?= base_url('KasRT/delKas/' . (int)$kel->idKas); ?>">
                          <i class="zmdi zmdi-delete" style="color:red"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

              <thead>
                <?php
                  $sum = 0;
                  if (!empty($ttl)) {
                    foreach ($ttl as $total) {
                      $sum += (int)$total->total;
                    }
                  }
                ?>
                <tr>
                  <th colspan="3" scope="col">TOTAL <small>(Pengeluaran)</small></th>
                  <th scope="col">Rp <?= rupiah($sum); ?></th>
                  <th scope="col">&nbsp;</th>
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

  <!-- ========= MODAL: Tambah Kas Keluar ========= -->
  <div class="modal fade" id="addKasKeluarModal" tabindex="-1" role="dialog" aria-labelledby="addKasKeluarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h4 class="modal-title" id="addKasKeluarLabel">Tambah Kas Keluar</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>

        <div class="modal-body">
          <div class="login-form">
            <form action="<?= base_url('kasRT/addKas'); ?>" method="post">
              <?php if ($this->security->get_csrf_token_name()): ?>
                <input type="hidden"
                       name="<?= $this->security->get_csrf_token_name(); ?>"
                       value="<?= $this->security->get_csrf_hash(); ?>">
              <?php endif; ?>

              <!-- Nomor tampilan saja (tidak dikirim) -->
              <div class="form-group">
                <label>Nomor</label>
                <input class="form-control" type="text"
                       value="<?= isset($keluar) ? (count($keluar) + 1) : '1'; ?>"
                       readonly>
              </div>

              <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control" name="keterangan" placeholder="Keterangan" required><?= set_value('keterangan'); ?></textarea>
              </div>

              <div class="form-group">
                <label>Tanggal</label>
                <input class="form-control" type="date" name="tanggal" value="<?= set_value('tanggal'); ?>" required>
              </div>

              <div class="form-group">
                <label>Jumlah</label>
                <input class="form-control" type="number" name="jumlah" placeholder="Jumlah Kas Keluar" value="<?= set_value('jumlah'); ?>" required>
              </div>

              <!-- jenis diset keluar -->
              <input type="hidden" name="jenis" value="keluar">

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Confirm</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- end modal addKasKeluar -->

  <!-- ========= MODAL: Edit Kas Keluar ========= -->
  <?php if (!empty($keluar)): foreach ($keluar as $val): ?>
    <div class="modal fade" id="editKasModal<?= (int)$val->idKas; ?>" tabindex="-1" role="dialog" aria-labelledby="editKasModalLabel<?= (int)$val->idKas; ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">

          <div class="modal-header">
            <h4 class="modal-title" id="editKasModalLabel<?= (int)$val->idKas; ?>">Edit Kas Keluar</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
          </div>

          <div class="modal-body">
            <div class="login-form">
              <form action="<?= base_url('KasRT/editkas'); ?>" method="post">
                <?php if ($this->security->get_csrf_token_name()): ?>
                  <input type="hidden"
                         name="<?= $this->security->get_csrf_token_name(); ?>"
                         value="<?= $this->security->get_csrf_hash(); ?>">
                <?php endif; ?>

                <input type="hidden" name="idKas" value="<?= (int)$val->idKas; ?>">

                <div class="form-group">
                  <label>Keterangan</label>
                  <textarea class="form-control" name="keterangan" required><?= htmlspecialchars($val->keterangan, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="form-group">
                  <label>Tanggal</label>
                  <input class="form-control" type="date" name="tanggal" value="<?= htmlspecialchars($val->tanggal, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                  <label>Jumlah</label>
                  <input class="form-control" type="number" name="jumlah" value="<?= (int)$val->jumlah; ?>">
                </div>

                <!-- jenis dipertahankan -->
                <input type="hidden" name="jenis" value="<?= htmlspecialchars($val->jenis, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Confirm</button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  <?php endforeach; endif; ?>
  <!-- end modal editKasModal -->

  <!-- ========= Modal Konfirmasi Hapus ========= -->
  <div class="modal fade" id="deleteKasModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title font-weight-bold">Are you sure?</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        </div>
        <div class="modal-body text-muted">
          Data will be deleted permanently.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <a href="#" id="btn-confirm-delete" class="btn btn-danger">Delete</a>
        </div>
      </div>
    </div>
  </div>
  <!-- ======= END Modal Konfirmasi Hapus ======= -->

  <?php if ($this->session->flashdata('message')): ?>
    <?= $this->session->flashdata('message'); ?>
  <?php endif; ?>
</div>

<!-- ======= Script: set URL delete ke tombol modal ======= -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var confirmBtn = document.getElementById('btn-confirm-delete');

    document.querySelectorAll('.btn-delete').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var url = this.getAttribute('data-url');
        var id  = this.getAttribute('data-id');

        confirmBtn.setAttribute('href', url);
        confirmBtn.setAttribute('data-row', 'row-' + id);
      });
    });
  });
</script>
