<?php
// Dashboard orang tua: pengeluaran hari ini dan bulan ini untuk tiap anak
$anak = $db->all(
    "SELECT u.id, u.nama,
        COALESCE(SUM(CASE WHEN p.tanggal = CURDATE() THEN p.nominal END), 0) AS hari_ini,
        COALESCE(SUM(CASE WHEN YEAR(p.tanggal) = YEAR(CURDATE())
                           AND MONTH(p.tanggal) = MONTH(CURDATE()) THEN p.nominal END), 0) AS bulan_ini
     FROM users u LEFT JOIN pengeluaran p ON p.user_id = u.id
     WHERE u.role = 'anak'
     GROUP BY u.id, u.nama
     ORDER BY u.nama"
);

page_header("Beranda");
?>
<div class="row">
  <?php foreach ($anak as $a): ?>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header"><h3 class="card-title"><?= e($a['nama']) ?></h3></div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <div class="text-secondary">Hari ini</div>
              <div class="fs-4 fw-bold"><?= rupiah($a['hari_ini']) ?></div>
            </div>
            <div class="col-6">
              <div class="text-secondary">Bulan ini</div>
              <div class="fs-4 fw-bold"><?= rupiah($a['bulan_ini']) ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$anak): ?>
    <div class="col-12"><div class="alert alert-info">Belum ada akun anak.</div></div>
  <?php endif; ?>
</div>
<?php page_footer(); ?>
