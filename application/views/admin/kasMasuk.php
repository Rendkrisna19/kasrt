<!-- PAGE CONTENT-->
<div class="page-content--bgf7">

  <!-- DATA TABLE-->
  <section class="p-t-60">
    <div class="container">
      <div class="row">
        <div class="col-md-12">

          <div class="table-data__tool">
            <div class="table-data__tool-left">
              <h3 class="title-5 m-b-35">Data Kas Masuk</h3>
            </div>
            <div class="table-data__tool-right">
              <button class="au-btn au-btn-icon au-btn--green au-btn--small"
                      data-toggle="modal" data-target="#addKasMasukModal">
                <i class="zmdi zmdi-plus"></i> Pemasukan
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

                // Jika kamu pakai pagination, ganti jadi:
                // $start = (int)$this->uri->segment(3, 0);
                // $no = $start + 1;

                foreach ($masuk as $msk): ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($msk->keterangan, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= date('d-m-Y', strtotime($msk->tanggal)); ?></td>
                    <td class="process">Rp <?= rupiah((int)$msk->jumlah); ?></td>
                    <td>
                      <div class="table-data-feature">
                        <!-- Edit -->
                        <button class="item"
                                data-toggle="modal"
                                data-target="#editKasModal<?= (int)$msk->idKas; ?>"
                                title="Edit">
                          <i class="zmdi zmdi-edit"></i>
                        </button>

                        <!-- Delete (rapikan <a>) -->
                        <a class="item" href="#!"
                           title="Delete"
                           onclick="deleteConfirm('<?= base_url('KasRT/delkas/' . (int)$msk->idKas); ?>')">
                          <i class="zmdi zmdi-delete" style="color:red"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

              <thead>
                <?php
                // Total pemasukan (dari $ttl)
                $sum = 0;
                if (!empty($ttl)) {
                  foreach ($ttl as $total) {
                    $sum += (int)$total->total;
                  }
                }
                ?>
                <tr>
                  <th colspan="3" scope="col">TOTAL <small>(Pemasukan)</small></th>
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

  <!-- =========================
       MODAL: Tambah Kas Masuk
  ========================== -->
  <div class="modal fade" id="addKasMasukModal" tabindex="-1" role="dialog" aria-labelledby="addKasMasukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h4 class="modal-title" id="addKasMasukLabel">Tambah Kas Masuk</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div class="login-form">
            <form action="<?= base_url('KasRT/addKas'); ?>" method="post">
              <?php if ($this->security->get_csrf_token_name()): ?>
                <input type="hidden"
                       name="<?= $this->security->get_csrf_token_name(); ?>"
                       value="<?= $this->security->get_csrf_hash(); ?>">
              <?php endif; ?>

              <!-- Nomor tampilan saja (tidak ikut submit) -->
              <div class="form-group">
                <label>Nomor</label>
                <input class="form-control" type="text"
                       value="<?= isset($masuk) ? (count($masuk) + 1) : '1'; ?>"
                       readonly>
              </div>

              <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control" name="keterangan" id="keterangan"
                          placeholder="Keterangan" required><?= set_value('keterangan'); ?></textarea>
              </div>

              <div class="form-group">
                <label>Tanggal</label>
                <input class="form-control" type="date" name="tanggal" id="tanggal"
                       value="<?= set_value('tanggal'); ?>" required>
              </div>

              <div class="form-group">
                <label>Jumlah</label>
                <input class="form-control" type="number" name="jumlah" id="jumlah"
                       placeholder="Jumlah Kas Masuk" value="<?= set_value('jumlah'); ?>" required>
              </div>

              <!-- jenis diset 'masuk' -->
              <input type="hidden" name="jenis" value="masuk">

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
  <!-- End modal addKasMasuk -->

  <!-- =========================
       MODAL: Edit Kas Masuk
  ========================== -->
  <?php if (!empty($masuk)): foreach ($masuk as $val): ?>
    <div class="modal fade" id="editKasModal<?= (int)$val->idKas; ?>" tabindex="-1" role="dialog" aria-labelledby="editKasModalLabel<?= (int)$val->idKas; ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">

          <div class="modal-header">
            <h4 class="modal-title" id="editKasModalLabel<?= (int)$val->idKas; ?>">Edit Kas Masuk</h4>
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
  <!-- End modal editKasModal -->

  <style>
    .table-bayar-warga {
      width: 100%;
      margin-top: 40px;
      border-collapse: collapse;
      background: #fff;
      font-size: 15px;
    }
    .table-bayar-warga th,
    .table-bayar-warga td {
      border: 1px solid #e5e5e5;
      padding: 10px 12px;
      text-align: center;
    }
    .table-bayar-warga th {
      background: #333;
      color: #fff;
      font-weight: 600;
    }
    .table-bayar-warga tr:nth-child(even) {
      background: #f7f7f7;
    }
  </style>

</div>
<!-- END PAGE CONTENT-->
