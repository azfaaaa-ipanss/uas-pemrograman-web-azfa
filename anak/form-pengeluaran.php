<?php

$error = "";

if (isset($_POST['csimpan'])) {
    $tanggal  = $_POST['tanggal'] ?? '';
    $nominal  = (float) preg_replace('/[^0-9]/', '', $_POST['nominal'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $catatan  = trim($_POST['catatan'] ?? '');
    $user_id  = $_SESSION['user_id'];   // dari session, bukan form
    $foto     = null;

    // 1. validasi
    if ($nominal <= 0) {
        $error = "Nominal harus lebih dari 0.";
    } elseif ($tanggal === '') {
        $error = "Tanggal wajib diisi.";
    }

    // 2. upload foto 
    if ($error === "" && isset($_FILES['foto_struk']) && $_FILES['foto_struk']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['foto_struk'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $error = "Upload gagal (kode " . $f['error'] . ").";
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $error = "Ukuran foto maksimal 2 MB.";
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;

            if ($ext === null) {
                $error = "Hanya file JPG atau PNG.";
            } else {
                $dir = __DIR__ . "/../uploads/";
                if (!is_dir($dir)) mkdir($dir, 0777, true);

                $foto = uniqid("struk_", true) . "." . $ext;
                if (!move_uploaded_file($f['tmp_name'], $dir . $foto)) {
                    $error = "Gagal menyimpan file.";
                }
            }
        }
    }

    // 3. insert
    if ($error === "") {
        try {
            $db->run(
                "INSERT INTO pengeluaran (user_id, tanggal, nominal, kategori, catatan, foto_struk)
                 VALUES (?,?,?,?,?,?)",
                [$user_id, $tanggal, $nominal, $kategori, $catatan, $foto]
            );

            // 4. redirect
            header("Location: ./?page=pengeluaran");
            exit;
        } catch (PDOException $ex) {
            $error = "Gagal simpan: " . $ex->getMessage();
        }
    }
}

page_header("Tambah Pengeluaran");
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Masukkan data pengeluaran</h3></div>
  <div class="card-body">

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required
               value="<?= e($_POST['tanggal'] ?? date('Y-m-d')) ?>">
      </div>

      <div class="form-group">
        <label>Nominal (Rp)</label>
        <input type="text" name="nominal" class="form-control" inputmode="numeric"
               placeholder="contoh: 13.000" required
               value="<?= e($_POST['nominal'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Kategori</label>
        <select name="kategori" class="form-control">
          <?php foreach (['Makanan', 'Transportasi', 'Belanja', 'Tagihan', 'Lainnya'] as $k): ?>
            <option <?= (($_POST['kategori'] ?? '') === $k) ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Catatan</label>
        <textarea name="catatan" class="form-control" rows="2"><?= e($_POST['catatan'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label>Foto struk (JPG/PNG, maks 2 MB)</label>
        <input type="file" name="foto_struk" class="form-control-file" accept="image/jpeg,image/png">
      </div>

      <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
    </form>
  </div>
</div>
<?php page_footer(); ?>