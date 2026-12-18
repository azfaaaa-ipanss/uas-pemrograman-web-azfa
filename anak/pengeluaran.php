<?php
$user_id = $_SESSION['user_id'];

// Hapus (harus sebelum page_header supaya redirect jalan)
if (isset($_POST['hapus'])) {
    $id = (int) ($_POST['id'] ?? 0);

    // cek kepemilikan: hanya baris milik user login
    $row = $db->one("SELECT foto_struk FROM pengeluaran WHERE id = ? AND user_id = ?", [$id, $user_id]);

    if ($row) {
        $db->run("DELETE FROM pengeluaran WHERE id = ? AND user_id = ?", [$id, $user_id]);

        if (!empty($row['foto_struk'])) {
            $path = __DIR__ . "/../uploads/" . basename($row['foto_struk']);
            if (is_file($path)) unlink($path);
        }
    }
    header("Location: ./?page=pengeluaran");
    exit;
}

$data  = $db->all(
    "SELECT * FROM pengeluaran WHERE user_id = ? ORDER BY tanggal DESC, id DESC",
    [$user_id]
);
$total = array_sum(array_column($data, 'nominal'));

page_header("Pengeluaran Saya");
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar pengeluaran</h3>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Kategori</th>
          <th>Nominal</th>
          <th>Catatan</th>
          <th>Foto struk</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$data): ?>
          <tr><td colspan="6" class="text-center">Belum ada pengeluaran.</td></tr>
        <?php endif; ?>

        <?php foreach ($data as $r): ?>
          <tr>
            <td><?= e(date('d-m-Y', strtotime($r['tanggal']))) ?></td>
            <td><?= e($r['kategori']) ?></td>
            <td><?= rupiah($r['nominal']) ?></td>
            <td><?= e($r['catatan']) ?></td>
            <td>
              <?php if (!empty($r['foto_struk'])): ?>
                <a href="../uploads/<?= e($r['foto_struk']) ?>" target="_blank">
                  <img src="../uploads/<?= e($r['foto_struk']) ?>" alt="struk"
                       style="height:48px;border-radius:4px;">
                </a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td>
              <form method="post" onsubmit="return confirm('Hapus pengeluaran ini?');" style="margin:0">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <button type="submit" name="hapus" class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <?php if ($data): ?>
      <tfoot>
        <tr>
          <th colspan="2">Total</th>
          <th colspan="4"><?= rupiah($total) ?></th>
        </tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>
</div>
<?php page_footer(); ?>