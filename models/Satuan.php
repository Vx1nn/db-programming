<?php
class Satuan {
    private $conn;
    private $view = "view_all_satuan";
    private $table = "satuan";
    private $view_active = "view_active_satuan";
    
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
        $query = "INSERT INTO " . $this->table . " (nama_satuan, status) VALUES (:nama, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $data['nama_satuan']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table . " SET nama_satuan=:nama, status=:status WHERE idsatuan=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $data['nama_satuan']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':id', $data['idsatuan']);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE idsatuan = :id";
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