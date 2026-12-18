<?php
// Penjaga akses + layout AdminLTE untuk role 'anak'
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'anak') {
    header("Location: ../");
    exit;
}
require_once '../config.php';
$db = new Database();

$judul = "Anak";
$menu = [
    ["Beranda",          "./",                       "bi-speedometer2", ""],
    ["Pengeluaran Saya", "./?page=pengeluaran",      "bi-wallet2",      "pengeluaran"],
    ["Tambah Pengeluaran","./?page=tambah-pengeluaran","bi-plus-circle", "tambah-pengeluaran"],
];

require_once '../layout/header.php';
require_once 'route.php';
require_once '../layout/footer.php';
