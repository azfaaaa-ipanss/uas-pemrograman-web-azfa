<?php
// Halaman login CatatSaku
session_start();
require_once 'config.php';

// Sudah login: langsung ke folder sesuai role
if (isset($_SESSION['role'])) {
    header("Location: ./" . $_SESSION['role']);
    exit;
}

$error = "";

if (isset($_POST['clogin'])) {
    $db = new Database();
    $user = $db->one("SELECT * FROM users WHERE user = ?", [trim($_POST['tuser'])]);

    if ($user && password_verify($_POST['tpass'], $user['pass'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role']; // 'anak' atau 'orangtua'
        header("Location: ./" . $user['role']);
        exit;
    }
    $error = "Username atau password salah!";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CatatSaku | Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="container" style="max-width: 380px; margin-top: 12vh;">
    <h1 class="text-center mb-4"><b>CatatSaku</b></h1>
    <div class="card shadow-sm">
      <div class="card-body">
        <p class="text-center">Masukkan username dan password</p>
        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
          <input type="text" name="tuser" class="form-control mb-3" placeholder="Username" required>
          <input type="password" name="tpass" class="form-control mb-3" placeholder="Password" required>
          <input type="submit" name="clogin" value="Masuk" class="btn btn-primary w-100">
        </form>
      </div>
    </div>
  </main>
</body>
</html>
