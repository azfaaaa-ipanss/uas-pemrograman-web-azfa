<?php
// Daftar semua pengeluaran + filter. Orang tua hanya melihat.
$anak = $db->all("SELECT id, nama FROM users WHERE role='anak' ORDER BY nama");

$f_anak   = (int)($_GET['anak'] ?? 0);
$f_dari   = $_GET['dari'] ?? '';
$f_sampai = $_GET['sampai'] ?? '';

$sql = "SELECT p.*, u.nama FROM pengeluaran p JOIN users u ON u.id = p.user_id WHERE 1=1";
$par = [];
if ($f_anak)   { $sql .= " AND p.user_id = ?";  $par[] = $f_anak; }
if ($f_dari)   { $sql .= " AND p.tanggal >= ?"; $par[] = $f_dari; }
if ($f_sampai) { $sql .= " AND p.tanggal <= ?"; $par[] = $f_sampai; }
$data  = $db->all($sql . " ORDER BY p.tanggal DESC, p.id DESC", $par);
$total = array_sum(array_column($data, 'nominal'));

page_header("Semua Pengeluaran");
?>
<div class="card mb-3">
  <div class="card-body">
    <form method="get" class="row g-2">
      <input type="hidden" name="page" value="pengeluaran">
      <div class="col-md-3">
        <select name="anak" class="form-select">
          <option value="0">Semua anak</option>
          <?php foreach ($anak as $a): ?>
            <option value="<?= (int)$a['id'] ?>" <?= $f_anak === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><input type="date" name="dari" class="form-control" value="<?= e($f_dari) ?>"></div>
      <div class="col-md-3"><input type="date" name="sampai" class="form-control" value="<?= e($f_sampai) ?>"></div>
      <div class="col-md-3"><button class="btn btn-primary">Tampilkan</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Total: <b><?= rupiah($total) ?></b></h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap mb-0">
      <thead>
        <tr><th>Tanggal</th><th>Anak</th><th>Kategori</th><th class="text-end">Nominal</th><th>Catatan</th><th>Struk</th></tr>
      </thead>
      <tbody>
        <?php foreach ($data as $r): ?>
          <tr>
            <td><?= e(date('d-m-Y', strtotime($r['tanggal']))) ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['kategori']) ?></td>
            <td class="text-end"><?= rupiah($r['nominal']) ?></td>
            <td><?= e($r['catatan']) ?></td>
            <td>
              <?php if ($r['foto_struk']): ?>
                <a href="../uploads/<?= e($r['foto_struk']) ?>" target="_blank">Lihat</a>
              <?php else: ?>-<?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$data): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php page_footer(); ?>