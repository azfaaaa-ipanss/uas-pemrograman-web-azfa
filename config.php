<?php
// Koneksi database CatatSaku (PDO + prepared statement)
class Database
{
    private $db;
    private $host = "localhost";
    private $port = "3306";
    private $dbname = "catat_saku";
    private $username = "root";
    private $password = "";

    public function __construct()
    {
        $this->db = new PDO(
            "mysql:host=$this->host;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
            $this->username,
            $this->password
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    // Ambil banyak baris: $db->all("SELECT * FROM users WHERE role=?", ["anak"])
    public function all($sql, $params = [])
    {
        $q = $this->db->prepare($sql);
        $q->execute($params);
        return $q->fetchAll();
    }

    // Ambil satu baris
    public function one($sql, $params = [])
    {
        $q = $this->db->prepare($sql);
        $q->execute($params);
        return $q->fetch();
    }

    // INSERT / UPDATE / DELETE, mengembalikan jumlah baris terpengaruh
    public function run($sql, $params = [])
    {
        $q = $this->db->prepare($sql);
        $q->execute($params);
        return $q->rowCount();
    }
}

// Helper: cegah XSS saat mencetak data
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Helper: format rupiah
function rupiah($angka)
{
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}
