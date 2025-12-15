<?php
class Margin {
    private $conn;
    private $table = "margin_penjualan";
    private $view = "view_all_margin_penjualan";
    private $view_active = "view_active_margin_penjualan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->view . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActive() {
        $query = "SELECT * FROM" . $this->view_active . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (persen, status, iduser) 
                  VALUES (:persen, :status, :iduser)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':persen', $data['persen']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':iduser', $data['iduser']);
        
        return $stmt->execute();
    }

    public function update($data) {
        // Kita update juga 'updated_at' ke waktu sekarang
        $query = "UPDATE " . $this->table . " 
                  SET persen=:persen, status=:status, iduser=:iduser, updated_at=CURRENT_TIMESTAMP 
                  WHERE idmargin_penjualan=:id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':persen', $data['persen']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':iduser', $data['iduser']);
        $stmt->bindParam(':id', $data['idmargin_penjualan']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE idmargin_penjualan = :id";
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