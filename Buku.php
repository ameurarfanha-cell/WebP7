<?php
require_once "Database.php";

class Buku
{
    private $koneksi;

    public function __construct()
    {
        $db = new Database();
        $this->koneksi = $db->conn;
    }

    public function tampilData()
    {
        $hasil = [];
        $query = $this->koneksi->query("SELECT * FROM buku ORDER BY id_buku ASC");
        while ($row = $query->fetch_assoc()) {
            $hasil[] = $row;
        }
        return $hasil;
    }
}s