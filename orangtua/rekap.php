<?php
// Rekap pengeluaran: harian (30 hari terakhir) dan bulanan per kategori
$harian = $db->all(
  "SELECT p.tanggal, u.nama, SUM(p.nominal) AS total
   FROM pengeluaran p JOIN users u ON u.id = p.user_id
   WHERE p.tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
   GROUP BY p.tanggal, u.id, u.nama ORDER BY p.tanggal DESC");

$bulanan = $db->all(
  "SELECT DATE_FORMAT(p.tanggal,'%Y-%m') AS bulan, u.nama, p.kategori, SUM(p.nominal) AS total
   FROM pengeluaran p JOIN users u ON u.id = p.user_id
   GROUP BY bulan, u.id, u.nama, p.kategori ORDER BY bulan DESC, u.nama");

page_header("Rekap Pengeluaran");
?>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Harian (30 hari terakhir)</h3></div>
      <div class="card-body table-responsive p-0">
        <table class="table mb-0">
          <thead><tr><th>Tanggal</th><th>Anak</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            <?php foreach ($harian as $r): ?>
              <tr>
                <td><?= e(date('d-m-Y', strtotime($r['tanggal']))) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td class="text-end"><?= rupiah($r['total']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$harian): ?>
              <tr><td colspan="3" class="text-center text-secondary py-3">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Bulanan per kategori</h3></div>
      <div class="card-body table-responsive p-0">
        <table class="table mb-0">
          <thead><tr><th>Bulan</th><th>Anak</th><th>Kategori</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            <?php foreach ($bulanan as $r): ?>
              <tr>
                <td><?= e($r['bulan']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['kategori']) ?></td>
                <td class="text-end"><?= rupiah($r['total']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$bulanan): ?>
              <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php page_footer(); ?>