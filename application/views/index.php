<!-- PAGE CONTENT-->
<div class="page-content--bgf7">
  <!-- WELCOME-->
  <section class="welcome p-t-60">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h1 class="title-4">Selamat datang
            <span><?= htmlspecialchars($user['username']); ?>!</span>
          </h1>
          <hr class="line-seprate">
        </div>
      </div>
    </div>
  </section>
  <!-- END WELCOME-->

  <!-- STATISTIC -->
  <section class="statistic statistic2">
    <div class="container">
      <div class="row">
        <!-- Kas Masuk -->
        <div class="col-sm-6 col-lg-4">
          <div class="statistic__item statistic__item--green">
            <?php
              $totalMasuk = 0;
              foreach ($masuk as $tm) { $totalMasuk += (int)$tm->total; }
            ?>
            <h2 class="number">Rp <?= rupiah($totalMasuk); ?></h2>
            <span class="desc"><strong>Kas Masuk</strong></span>
            <div class="icon"><i class="zmdi zmdi-account-o"></i></div>
          </div>
        </div>

        <!-- Kas Keluar -->
        <div class="col-sm-6 col-lg-4">
          <div class="statistic__item statistic__item--orange">
            <?php
              $totalKeluar = 0;
              foreach ($keluar as $tk) { $totalKeluar += (int)$tk->total; }
            ?>
            <h2 class="number">Rp <?= rupiah($totalKeluar); ?></h2>
            <span class="desc"><strong>Kas Keluar</strong></span>
            <div class="icon"><i class="zmdi zmdi-shopping-cart"></i></div>
          </div>
        </div>

        <!-- Saldo -->
        <div class="col-sm-6 col-lg-4">
          <div class="statistic__item statistic__item--blue">
            <?php $saldo = $totalMasuk - $totalKeluar; ?>
            <h2 class="number">Rp <?= rupiah($saldo); ?></h2>
            <span class="desc"><strong>Saldo Kas</strong></span>
            <div class="icon"><i class="zmdi zmdi-calendar-note"></i></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- END STATISTIC -->
</div>
<!-- END PAGE CONTENT -->
