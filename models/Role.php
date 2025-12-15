<?php
class Role {
    private $conn;
    private $table = "role";
    private $view = "view_all_role"; 

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->view;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nama_role) {
        $query = "INSERT INTO " . $this->table . " (nama_role) VALUES (:nama)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama_role);
        return $stmt->execute();
    }

    public function update($id, $nama_role) {
        $query = "UPDATE " . $this->table . " SET nama_role = :nama WHERE idrole = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $nama_role);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE idrole = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        // Note: Akan gagal jika Role sedang dipakai oleh User (Foreign Key Constraint)
        try {
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function countAll() {
        $target = isset($this->view) ? $this->view : $this->table;
        $query = "SELECT COUNT(*) as total FROM " . $target;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>