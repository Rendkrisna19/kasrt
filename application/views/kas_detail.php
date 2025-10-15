<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Kas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Detail Kas</h2>
    <?php if (!empty($kas)) : ?>
        <table class="table table-bordered w-50">
            <tr><th>ID Kas</th><td><?= htmlspecialchars($kas['idKas']) ?></td></tr>
            <tr><th>Keterangan</th><td><?= htmlspecialchars($kas['keterangan']) ?></td></tr>
            <tr><th>Tanggal</th><td><?= htmlspecialchars($kas['tanggal']) ?></td></tr>
            <tr><th>Jumlah</th><td><?= htmlspecialchars($kas['jumlah']) ?></td></tr>
            <tr><th>Jenis</th><td><?= htmlspecialchars($kas['jenis']) ?></td></tr>
        </table>
        <a href="<?= base_url('kasrt') ?>" class="btn btn-primary">Kembali</a>
    <?php else : ?>
        <div class="alert alert-warning">Data kas tidak ditemukan.</div>
        <a href="<?= base_url('KasRT') ?>" class="btn btn-primary">Kembali</a>
    <?php endif; ?>
</div>
</body>
</html> 