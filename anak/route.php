<?php
// Router halaman role anak: ?page=...
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'pengeluaran':
        require_once 'pengeluaran.php';
        break;
    case 'tambah-pengeluaran':
        require_once 'form-pengeluaran.php';
        break;
    case 'hapus-pengeluaran':
        require_once 'del-pengeluaran.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
