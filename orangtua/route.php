<?php
// Router halaman role orangtua: ?page=...
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'pengeluaran':
        require_once 'pengeluaran.php';
        break;
    case 'rekap':
        require_once 'rekap.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
