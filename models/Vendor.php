<?php
class Vendor {
    private $conn;
    private $table = "vendor";
    private $view = "view_all_vendor";
    private $view_active = "view_active_vendor";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->view;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActive() {
        $query = "SELECT * FROM " . $this->view_active;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (nama_vendor, badan_hukum, status) 
                  VALUES (:nama, :badan_hukum, :status)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nama', $data['nama_vendor']);
        $stmt->bindParam(':badan_hukum', $data['badan_hukum']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " 
                  SET nama_vendor=:nama, badan_hukum=:badan_hukum, status=:status 
                  WHERE idvendor=:idvendor";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nama', $data['nama_vendor']);
        $stmt->bindParam(':badan_hukum', $data['badan_hukum']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':idvendor', $data['idvendor']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE idvendor = :id";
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