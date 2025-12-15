<?php
class Transaksi {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ================= PENGADAAN =================
    public function getAllPengadaan($filter = 'all') {
        $sql = "SELECT p.*, v.nama_vendor, u.username 
                FROM pengadaan p 
                JOIN vendor v ON p.idvendor = v.idvendor 
                JOIN user u ON p.iduser = u.iduser";
        
        if ($filter == 'proses') {
            $sql .= " WHERE p.status = '1'";
        } elseif ($filter == 'selesai') {
            $sql .= " WHERE p.status = '0'";
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createPengadaan($idUser, $idVendor, $items) {
        try {
            $this->conn->beginTransaction();

            // 1. Insert Header
            // Biarkan nilai default 0, Trigger akan mengupdate-nya setelah detail masuk
            $queryHeader = "INSERT INTO pengadaan (iduser, idvendor, sub_total_nilai, ppn, total_nilai, status) 
                            VALUES (:iduser, :idvendor, 0, 0, 0, '1')";
            $stmt = $this->conn->prepare($queryHeader);
            $stmt->bindParam(':iduser', $idUser);
            $stmt->bindParam(':idvendor', $idVendor);
            $stmt->execute();
            $idPengadaan = $this->conn->lastInsertId();

            // 2. Insert Details
            // PERBAIKAN: Hitung sub_total di sini agar masuk ke DB dengan nilai yang benar
            $queryDetail = "INSERT INTO detail_pengadaan (idpengadaan, idbarang, jumlah, harga_satuan, sub_total) 
                            VALUES (:idpengadaan, :idbarang, :jumlah, :harga, :subtotal)";
            $stmtDetail = $this->conn->prepare($queryDetail);

            foreach ($items as $item) {
                // Ambil harga master barang terbaru
                $stmtHarga = $this->conn->prepare("SELECT get_harga_barang(:id) as harga");
                $stmtHarga->bindParam(':id', $item['idbarang']);
                $stmtHarga->execute();
                $harga = $stmtHarga->fetch(PDO::FETCH_ASSOC)['harga'];

                // Hitung Subtotal Baris
                $subTotal = $harga * $item['jumlah'];

                $stmtDetail->bindParam(':idpengadaan', $idPengadaan);
                $stmtDetail->bindParam(':idbarang', $item['idbarang']);
                $stmtDetail->bindParam(':jumlah', $item['jumlah']);
                $stmtDetail->bindParam(':harga', $harga);
                $stmtDetail->bindParam(':subtotal', $subTotal); // Masukkan nilai asli
                
                $stmtDetail->execute();
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return $e->getMessage();
        }
    }

    public function getDetailPengadaanHistory($id) {
        $sql = "SELECT dp.iddetail_pengadaan, dp.idbarang, b.nama, dp.harga_satuan, dp.jumlah, dp.sub_total
                FROM detail_pengadaan dp
                JOIN barang b ON dp.idbarang = b.idbarang
                WHERE dp.idpengadaan = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetailPengadaanSisa($id) {
        $sql = "SELECT 
                    dp.iddetail_pengadaan, 
                    dp.idbarang, 
                    b.nama, 
                    dp.harga_satuan, 
                    dp.jumlah as jumlah_awal,
                    
                    -- Subquery: Total yang sudah diterima
                    COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM detail_penerimaan dpr
                        JOIN penerimaan p ON dpr.idpenerimaan = p.idpenerimaan
                        WHERE p.idpengadaan = dp.idpengadaan AND dpr.idbarang = dp.idbarang
                    ), 0) as sudah_diterima

                FROM detail_pengadaan dp
                JOIN barang b ON dp.idbarang = b.idbarang
                WHERE dp.idpengadaan = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Filter Logic: Hanya kembalikan barang yang Masih Ada Sisa
        $finalItems = [];
        foreach ($results as $row) {
            $sisa = $row['jumlah_awal'] - $row['sudah_diterima'];
            
            // Tambahkan data sisa ke array
            $row['jumlah_sisa'] = ($sisa < 0) ? 0 : $sisa; 

            // Jika masih ada sisa, masukkan ke list agar bisa diterima
            if ($sisa > 0) {
                $finalItems[] = $row;
            }
        }

        return $finalItems;
    }

    // ================= PENERIMAAN =================
    public function getAllPenerimaan() {
        $sql = "SELECT r.*, p.created_at as tgl_pesan, u.username 
                FROM penerimaan r 
                JOIN pengadaan p ON r.idpengadaan = p.idpengadaan
                JOIN user u ON r.iduser = u.iduser
                ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createPenerimaan($idUser, $idPengadaan, $items) {
        try {
            $this->conn->beginTransaction();

            // 1. Header
            $query = "INSERT INTO penerimaan (idpengadaan, iduser, status) VALUES (:idp, :idu, '1')";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':idp', $idPengadaan);
            $stmt->bindParam(':idu', $idUser);
            $stmt->execute();
            $idPenerimaan = $this->conn->lastInsertId();

            // 2. Detail
            $queryDetail = "INSERT INTO detail_penerimaan (idpenerimaan, idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                            VALUES (:idr, :idb, :jml, :hrg, :sub)";
            $stmtDetail = $this->conn->prepare($queryDetail);

            foreach ($items as $item) {
                if ($item['jumlah_terima'] > 0) {
                    $sub = $item['jumlah_terima'] * $item['harga_satuan']; // PHP calc for basic logic, DB trigger handles stock
                    
                    $stmtDetail->bindParam(':idr', $idPenerimaan);
                    $stmtDetail->bindParam(':idb', $item['idbarang']);
                    $stmtDetail->bindParam(':jml', $item['jumlah_terima']);
                    $stmtDetail->bindParam(':hrg', $item['harga_satuan']);
                    $stmtDetail->bindParam(':sub', $sub);
                    $stmtDetail->execute();
                }
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return $e->getMessage();
        }
    }

    // Ambil detail barang yang SUDAH diterima (untuk history)
    public function getDetailPenerimaan($idPenerimaan) {
        $sql = "SELECT dp.*, b.nama 
                FROM detail_penerimaan dp 
                JOIN barang b ON dp.idbarang = b.idbarang 
                WHERE dp.idpenerimaan = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $idPenerimaan);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================= PENJUALAN =================
    public function getAllPenjualan($filter = 'all') {
        $sql = "SELECT p.*, u.username 
                FROM penjualan p 
                JOIN user u ON p.iduser = u.iduser";
        
        // Filter logic periode bisa ditambah disini
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createPenjualan($idUser, $items) {
        try {
            $this->conn->beginTransaction();

            // 1. Ambil Margin Aktif
            $stmtM = $this->conn->prepare("SELECT idmargin_penjualan, persen FROM margin_penjualan WHERE status = 1 LIMIT 1");
            $stmtM->execute();
            $mData = $stmtM->fetch(PDO::FETCH_ASSOC);
            $idMargin = $mData['idmargin_penjualan'];
            $persen = $mData['persen'];

            // 2. Insert Header
            $query = "INSERT INTO penjualan (iduser, idmargin_penjualan, sub_total_nilai, ppn, total_nilai) 
                      VALUES (:idu, :idm, 0, 0, 0)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':idu', $idUser);
            $stmt->bindParam(':idm', $idMargin);
            $stmt->execute();
            $idPenjualan = $this->conn->lastInsertId();

            // 3. Insert Detail (Hitung Harga Jual di Sini)
            $queryDetail = "INSERT INTO detail_penjualan (idpenjualan, idbarang, jumlah, harga_satuan, sub_total)
                            VALUES (:idp, :idb, :jml, :harga, :sub)";
            $stmtDetail = $this->conn->prepare($queryDetail);

            foreach ($items as $item) {
                // Ambil Harga Dasar Barang
                $stmtH = $this->conn->prepare("SELECT harga_satuan FROM barang WHERE idbarang = :id");
                $stmtH->bindParam(':id', $item['idbarang']);
                $stmtH->execute();
                $hargaDasar = $stmtH->fetchColumn();

                // Hitung Harga Jual Fix
                $hargaJual = $hargaDasar + ($hargaDasar * $persen / 100);
                $subTotal = $hargaJual * $item['jumlah'];

                $stmtDetail->bindParam(':idp', $idPenjualan);
                $stmtDetail->bindParam(':idb', $item['idbarang']);
                $stmtDetail->bindParam(':jml', $item['jumlah']);
                $stmtDetail->bindParam(':harga', $hargaJual);
                $stmtDetail->bindParam(':sub', $subTotal);
                
                $stmtDetail->execute(); 
            }

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            if ($e->getCode() == '45000') {
                return "Validasi Stok Gagal: " . $e->getMessage();
            }
            return "System Error: " . $e->getMessage();
        }
    }

    public function getDetailPenjualan($id) {
        $sql = "SELECT dp.*, b.nama 
                FROM detail_penjualan dp 
                JOIN barang b ON dp.idbarang = b.idbarang 
                WHERE dp.idpenjualan = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================= STOK & UTILS =================
    public function getStokRealtime() {
        // Ambil Margin Aktif
        $stmtM = $this->conn->prepare("SELECT persen FROM margin_penjualan WHERE status = 1 LIMIT 1");
        $stmtM->execute();
        $margin = $stmtM->fetch(PDO::FETCH_ASSOC)['persen'] ?? 0; // Default 0 jika tidak ada

        // Ambil Stok & Hitung Harga Jual
        $sql = "SELECT 
                    b.idbarang, b.nama, b.jenis, s.nama_satuan, 
                    b.harga_satuan as harga_dasar,
                    -- Hitung Harga Jual (Base + Margin)
                    (b.harga_satuan + (b.harga_satuan * :margin / 100)) as harga_jual,
                    COALESCE((SELECT ks.stock FROM kartu_stok ks WHERE ks.idbarang = b.idbarang ORDER BY ks.idkartu_stok DESC LIMIT 1), 0) as stok_terakhir
                FROM barang b
                JOIN satuan s ON b.idsatuan = s.idsatuan
                WHERE b.status = 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':margin', $margin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHistoryStok($idbarang) {
        $sql = "SELECT * FROM kartu_stok WHERE idbarang = :id ORDER BY created_at DESC LIMIT 50";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $idbarang);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>