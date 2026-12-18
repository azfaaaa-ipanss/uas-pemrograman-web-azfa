<?php
// Penjaga akses + layout AdminLTE untuk role 'orangtua'
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'orangtua') {
    header("Location: ../");
    exit;
}
require_once '../config.php';
$db = new Database();

$judul = "Orang Tua";
$menu = [
    ["Beranda",          "./",                  "bi-speedometer2", ""],
    ["Semua Pengeluaran","./?page=pengeluaran", "bi-wallet2",      "pengeluaran"],
    ["Rekap",            "./?page=rekap",       "bi-bar-chart",    "rekap"],
];

require_once '../layout/header.php';
require_once 'route.php';
require_once '../layout/footer.php';
