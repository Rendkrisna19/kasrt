<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Set Password Baru | KAS-RT</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="<?= base_url(); ?>assets/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url(); ?>assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 540px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="mb-3">Setel Password Baru</h4>
      <p class="text-muted mb-4">Username terverifikasi: <strong><?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></p>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= $errors; ?></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('auth/setNewPassword'); ?>">
        <?php if ($this->security->get_csrf_token_name()): ?>
          <input type="hidden"
                 name="<?= $this->security->get_csrf_token_name(); ?>"
                 value="<?= $this->security->get_csrf_hash(); ?>">
        <?php endif; ?>

        <input type="hidden" name="username" value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>">

        <div class="form-group">
          <label>Password Baru</label>
          <input type="password" name="new_password1" class="form-control" required minlength="5" placeholder="Minimal 5 karakter">
        </div>
        <div class="form-group">
          <label>Konfirmasi Password Baru</label>
          <input type="password" name="new_password2" class="form-control" required minlength="5" placeholder="Ulangi password baru">
        </div>

        <button type="submit" class="btn btn-primary btn-block">Simpan Password</button>
        <a href="<?= site_url('auth'); ?>" class="btn btn-link btn-block">Kembali ke Login</a>
      </form>
    </div>
  </div>
</div>

<script src="<?= base_url(); ?>assets/vendor/jquery-3.2.1.min.js"></script>
<script src="<?= base_url(); ?>assets/vendor/bootstrap-4.1/bootstrap.min.js"></script>
</body>
</html>
