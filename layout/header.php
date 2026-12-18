<?php

$halaman_aktif = $_GET['page'] ?? '';

// Helper: buka bagian isi halaman (judul + breadcrumb)
function page_header($judul_halaman)
{
    ?>
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6"><h1 class="mb-0 fs-3"><?= e($judul_halaman) ?></h1></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Beranda</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?= e($judul_halaman) ?></li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <div class="app-content">
      <div class="container-fluid">
    <?php
}

function page_footer()
{
    echo "</div></div>";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CatatSaku | <?= e($judul) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Header -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup menu">
            <i class="bi bi-list"></i>
          </a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <img src="../assets/img/avatar.png" class="user-image rounded-circle shadow" alt="Foto profil">
            <span class="d-none d-md-inline"><?= e($_SESSION['nama']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <li class="user-header text-bg-primary">
              <img src="../assets/img/avatar.png" class="rounded-circle shadow" alt="Foto profil">
              <p><?= e($_SESSION['nama']) ?><small><?= e(ucfirst($_SESSION['role'])) ?></small></p>
            </li>
            <li class="user-footer">
              <a href="../logout.php" class="btn btn-outline-danger float-end">Keluar</a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="./" class="brand-link">
        <img src="../assets/img/AdminLTELogo.png" alt="Logo" class="brand-image opacity-75 shadow">
        <span class="brand-text fw-light">CatatSaku</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2" aria-label="Menu utama">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
          <?php foreach ($menu as $m): ?>
            <li class="nav-item">
              <a href="<?= e($m[1]) ?>" class="nav-link <?= ($m[3] === $halaman_aktif) ? 'active' : '' ?>">
                <i class="nav-icon bi <?= e($m[2]) ?>"></i>
                <p><?= e($m[0]) ?></p>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
          <label style="color: white">Ver 1.0.0</label>
        </div>
      </nav>
    </div>
  </aside>

  <!-- Isi halaman -->
  <main class="app-main">
