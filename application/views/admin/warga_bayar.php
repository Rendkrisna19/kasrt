<div class="container mt-4">
    <h3 class="mb-4">Daftar Warga yang Sudah Bayar Kas</h3>

    <button class="au-btn au-btn-icon au-btn--green au-btn--small mb-3" data-toggle="modal" data-target="#addBayarModal">
        <i class="zmdi zmdi-plus"></i>Tambah Pembayaran
    </button>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <div class="table-responsive m-b-40">
        <table class="table table-borderless table-data3">
            <thead>
                <tr>
                    <th style="text-align:center;">No</th>
                    <th style="text-align:center;">Nama Warga</th>
                    <th style="text-align:center;">Tanggal Bayar</th>
                    <th style="text-align:center;">Jumlah</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($masuk as $msk): if($msk->idWarga): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++; ?></td>
                    <td style="text-align:center;">
                        <?php foreach($warga as $w){ if($w->idWarga == $msk->idWarga){ echo htmlspecialchars($w->nama); break; } } ?>
                    </td>
                    <td style="text-align:center;"><?= date('Y-m-d', strtotime($msk->tanggal)); ?></td>
                    <td style="text-align:center;">Rp <?= rupiah($msk->jumlah); ?></td>
                    <td style="text-align:center;">
                        <div class="table-data-feature" style="justify-content:center;">
                            <!-- Edit -->
                            <button class="item" data-toggle="modal" data-target="#editBayarModal<?= $msk->idKas; ?>" title="Edit">
                                <i class="zmdi zmdi-edit"></i>
                            </button>

                            <!-- Delete pakai modal konfirmasi -->
                            <button 
                                class="item btn-delete" 
                                data-toggle="tooltip" 
                                data-placement="top" 
                                title="Delete"
                                data-url="<?= base_url('kasbayar/delete/'.$msk->idKas); ?>"
                                data-nama="<?php foreach($warga as $w){ if($w->idWarga == $msk->idWarga){ echo htmlspecialchars($w->nama); break; } } ?>"
                                >
                                <i class="zmdi zmdi-delete" style="color:red"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editBayarModal<?= $msk->idKas; ?>" tabindex="-1" role="dialog" aria-labelledby="editBayarModal" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Pembayaran Kas</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('kasbayar/edit'); ?>" method="post">
                                    <input type="hidden" name="idKas" value="<?= $msk->idKas; ?>">
                                    <div class="form-group">
                                        <label>Nama Warga</label>
                                        <select class="form-control" name="idWarga" required>
                                            <?php foreach($warga as $w): ?>
                                                <option value="<?= $w->idWarga ?>" <?= $w->idWarga == $msk->idWarga ? 'selected' : '' ?>><?= $w->nama ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input class="form-control" type="date" name="tanggal" value="<?= $msk->tanggal; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Jumlah</label>
                                        <input class="form-control" type="number" name="jumlah" value="<?= $msk->jumlah; ?>" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal Edit -->
                <?php endif; endforeach; ?>

                <?php if($no==1): ?>
                <tr><td colspan="5" class="text-center">Belum ada warga yang membayar kas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addBayarModal" tabindex="-1" role="dialog" aria-labelledby="addBayarModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Pembayaran Kas</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('kasbayar/add'); ?>" method="post">
                    <div class="form-group">
                        <label>Nama Warga</label>
                        <select class="form-control" name="idWarga" required>
                            <option value="">-- Pilih Warga --</option>
                            <?php foreach($warga as $w): ?>
                                <option value="<?= $w->idWarga ?>"><?= $w->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input class="form-control" type="date" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input class="form-control" type="number" name="jumlah" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Tambah -->

<!-- ===== Modal Konfirmasi Hapus (Reusable) ===== -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Yakin ingin menghapus data pembayaran <strong id="delNamaWarga">ini</strong>? Tindakan ini tidak bisa dibatalkan.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
        <a id="btnDeleteYes" href="#" class="btn btn-danger px-3">Hapus</a>
      </div>
    </div>
  </div>
</div>

<!-- ===== Script kecil untuk modal hapus ===== -->
<script>
  (function(){
    // delegasi klik untuk tombol hapus
    document.addEventListener('click', function(e){
      var btn = e.target.closest('.btn-delete');
      if(!btn) return;

      e.preventDefault();
      var url  = btn.getAttribute('data-url');
      var nama = btn.getAttribute('data-nama') || 'pembayaran ini';

      // set info ke modal
      document.getElementById('delNamaWarga').textContent = nama;
      document.getElementById('btnDeleteYes').setAttribute('href', url);

      // buka modal
      $('#confirmDeleteModal').modal('show');
    }, false);
  })();
</script>
