<?php
class Barang {
    private $conn;
    private $table = "barang";
    private $view = "view_all_barang";
    private $view_active = "view_active_barang";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Mengambil semua barang (untuk Admin)
    public function getAll() {
        $query = "SELECT * FROM " . $this->view;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil barang aktif (untuk Transaksi)
    public function getActive() {
        $query = "SELECT * FROM " . $this->view_active;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil harga menggunakan Function Database
    public function getHarga($idbarang) {
        $query = "SELECT get_harga_barang(:idbarang) as harga";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':idbarang', $idbarang);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['harga'];
    }

    // Fitur Search menggunakan Stored Procedure
    public function searchGlobal($keyword) {
        $query = "CALL sp_search(:keyword)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // CRUD Sederhana (Create/Update/Delete) ...
    // (Akan ditambahkan sesuai kebutuhan Master CRUD nanti)

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (jenis, nama, idsatuan, status, harga_satuan) 
                  VALUES (:jenis, :nama, :idsatuan, :status, :harga)";
        $stmt = $this->conn->prepare($query);
        // Sanitasi sederhana
        $stmt->bindParam(':jenis', $data['jenis']);
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':idsatuan', $data['idsatuan']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':harga', $data['harga']);
        
        return $stmt->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                  SET jenis=:jenis, nama=:nama, idsatuan=:idsatuan, status=:status, harga_satuan=:harga 
                  WHERE idbarang=:idbarang";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':jenis', $data['jenis']);
        $stmt->bindParam(':nama', $data['nama']);
        $stmt->bindParam(':idsatuan', $data['idsatuan']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':harga', $data['harga']);
        $stmt->bindParam(':idbarang', $data['idbarang']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE idbarang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function countAll() {
        $target = isset($this->view_active) ? $this->view_active : $this->table;
        $query = "SELECT COUNT(*) as total FROM " . $target;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>