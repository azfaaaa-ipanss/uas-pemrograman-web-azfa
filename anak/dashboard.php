<?php
// Dashboard anak: total pengeluaran hari ini, bulan ini, dan jumlah catatan hari ini
$uid = $_SESSION['user_id'];

$hari = $db->one(
    "SELECT COALESCE(SUM(nominal),0) AS total, COUNT(*) AS jml
     FROM pengeluaran WHERE user_id = ? AND tanggal = CURDATE()",
    [$uid]
);
$bulan = $db->one(
    "SELECT COALESCE(SUM(nominal),0) AS total
     FROM pengeluaran
     WHERE user_id = ? AND YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())",
    [$uid]
);

page_header("Beranda");
?>
<div class="row">
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-calendar-day"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pengeluaran hari ini</span>
        <span class="info-box-number"><?= rupiah($hari['total']) ?></span>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-calendar-month"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pengeluaran bulan ini</span>
        <span class="info-box-number"><?= rupiah($bulan['total']) ?></span>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-receipt"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Catatan hari ini</span>
        <span class="info-box-number"><?= (int)$hari['jml'] ?></span>
      </div>
    </div>
  </div>
</div>
<?php page_footer(); ?>
