<?php
class User {
    private $conn;
    private $table = "user"; // Untuk Auth check raw table
    private $view = "view_all_user"; 

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        // Ambil data user berdasarkan username
        $query = "SELECT * FROM " . $this->view . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Verifikasi password (disarankan pakai password_verify jika hash, tapi sesuai schema pakai plain/string comparison dulu)
            if ($password == $row['password']) { // Ganti logic ini jika nanti pakai HASH
                return $row;
            }
        }
        return false;
    }

    public function getAllUsers() {
        $query = "SELECT * FROM " . $this->view;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (username, password, idrole) 
                  VALUES (:username, :password, :idrole)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':password', $data['password']);
        $stmt->bindParam(':idrole', $data['idrole']);
        
        return $stmt->execute();
    }

    public function update($data) {
        // Cek apakah password diubah atau tidak
        if (!empty($data['password'])) {
            $query = "UPDATE " . $this->table . " 
                      SET username=:username, password=:password, idrole=:idrole 
                      WHERE iduser=:iduser";
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET username=:username, idrole=:idrole 
                      WHERE iduser=:iduser";
        }
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':idrole', $data['idrole']);
        $stmt->bindParam(':iduser', $data['iduser']);
        
        if (!empty($data['password'])) {
            $stmt->bindParam(':password', $data['password']);
        }
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE iduser = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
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