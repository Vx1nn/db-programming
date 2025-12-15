<?php
include_once 'models/Transaksi.php';
include_once 'models/Barang.php';
include_once 'models/Vendor.php';

class TransaksiController {
    private $db;
    private $model;
    private $barangModel;
    private $vendorModel;

    public function __construct($db) {
        $this->db = $db;
        $this->model = new Transaksi($db);
        $this->barangModel = new Barang($db);
        $this->vendorModel = new Vendor($db);
    }

    // --- PENGADAAN ---
    public function pengadaanIndex() {
        $filter = $_GET['filter'] ?? 'all';
        $data_pengadaan = $this->model->getAllPengadaan($filter);
        require_once 'views/transaksi/pengadaan_list.php';
    }

    public function pengadaanCreate() {
        $vendors = $this->vendorModel->getActive();
        $barangs = $this->barangModel->getActive();
        require_once 'views/transaksi/pengadaan_form.php';
    }

    public function pengadaanSave() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idVendor = $_POST['idvendor'];
            $items = json_decode($_POST['items_json'], true); // Terima JSON string dari frontend
            $idUser = $_SESSION['user_session']['iduser'];

            if (empty($items)) {
                $_SESSION['flash_message'] = "Belum ada barang dipilih!";
                $_SESSION['flash_type'] = "warning";
                header("Location: index.php?page=pengadaan&action=create");
                exit;
            }

            $result = $this->model->createPengadaan($idUser, $idVendor, $items);

            if ($result === true) {
                $_SESSION['flash_message'] = "Pengadaan berhasil disimpan!";
                $_SESSION['flash_type'] = "success";
                header("Location: index.php?page=pengadaan");
            } else {
                $_SESSION['flash_message'] = "Gagal: " . $result;
                $_SESSION['flash_type'] = "danger";
                header("Location: index.php?page=pengadaan&action=create");
            }
        }
    }

    public function getDetailPengadaanJson() {
        ob_clean(); // Wajib: Bersihkan buffer output
        
        $id = $_GET['id'];
        // Panggil method KHUSUS HISTORY
        $data = $this->model->getDetailPengadaanHistory($id);
        
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // --- PENERIMAAN ---
    public function penerimaanIndex() {
        $data_penerimaan = $this->model->getAllPenerimaan();
        require_once 'views/transaksi/penerimaan_list.php';
    }

    public function penerimaanCreate() {
        // Ambil daftar pengadaan yang statusnya masih '1' (Proses)
        $pengadaan_list = $this->model->getAllPengadaan('proses');
        require_once 'views/transaksi/penerimaan_form.php';
    }

    public function getPenerimaanItemsJson() {
        ob_clean(); // Wajib: Bersihkan buffer output
        
        $idPengadaan = $_GET['idpengadaan'];
        // Panggil method KHUSUS SISA
        $data = $this->model->getDetailPengadaanSisa($idPengadaan);
        
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function penerimaanSave() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idPengadaan = $_POST['idpengadaan'];
            $idUser = $_SESSION['user_session']['iduser'];
            
            // Format array dari POST form table
            $items = [];
            if (isset($_POST['idbarang'])) {
                foreach ($_POST['idbarang'] as $key => $val) {
                    $items[] = [
                        'idbarang' => $_POST['idbarang'][$key],
                        'jumlah_terima' => $_POST['jumlah_terima'][$key],
                        'harga_satuan' => $_POST['harga_satuan'][$key] // Hidden field
                    ];
                }
            }

            $result = $this->model->createPenerimaan($idUser, $idPengadaan, $items);
            
            if ($result === true) {
                $_SESSION['flash_message'] = "Penerimaan berhasil diproses!";
                $_SESSION['flash_type'] = "success";
                header("Location: index.php?page=penerimaan");
            } else {
                $_SESSION['flash_message'] = "Error: " . $result;
                $_SESSION['flash_type'] = "danger";
                header("Location: index.php?page=penerimaan&action=create");
            }
        }
    }

    // Endpoint JSON untuk Modal Detail Penerimaan
    public function getDetailPenerimaanJson() {
        // PENTING: Bersihkan buffer agar tidak ada spasi/error PHP yang ikut terkirim
        ob_clean(); 
        
        $id = $_GET['id'];
        $data = $this->model->getDetailPenerimaan($id);
        
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // --- PENJUALAN ---
    public function penjualanIndex() {
        $data_penjualan = $this->model->getAllPenjualan();
        require_once 'views/transaksi/penjualan_list.php';
    }

    public function penjualanCreate() {
        // Load Stok Realtime untuk validasi frontend
        $stok_list = $this->model->getStokRealtime();
        require_once 'views/transaksi/penjualan_form.php';
    }

    public function penjualanSave() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $items = json_decode($_POST['items_json'], true);
            $idUser = $_SESSION['user_session']['iduser'];

            if (empty($items)) {
                $_SESSION['flash_message'] = "Keranjang kosong!";
                $_SESSION['flash_type'] = "warning";
                header("Location: index.php?page=penjualan&action=create");
                exit;
            }

            $result = $this->model->createPenjualan($idUser, $items);

            if ($result === true) {
                $_SESSION['flash_message'] = "Penjualan berhasil!";
                $_SESSION['flash_type'] = "success";
                header("Location: index.php?page=penjualan");
            } else {
                // Menangkap error dari Trigger Stok
                $_SESSION['flash_message'] = $result; 
                $_SESSION['flash_type'] = "danger";
                header("Location: index.php?page=penjualan&action=create");
            }
        }
    }

    public function getDetailPenjualanJson() {
        ob_clean(); // Wajib: Bersihkan buffer output (Ini penyebab error penjualan sebelumnya)
        
        $id = $_GET['id'];
        // Method ini tidak berubah di model, tapi controller harus bersih
        $data = $this->model->getDetailPenjualan($id);
        
        header('Content-Type: application/json');
        // Cek jika data kosong, kirim array kosong valid
        echo json_encode($data ?: []); 
        exit;
    }

    // --- LAPORAN STOK ---
    public function laporanStok() {
        $data_stok = $this->model->getStokRealtime();
        require_once 'views/laporan/stok.php';
    }

    public function getHistoryStokJson() {
        ob_clean(); // WAJIB: Bersihkan buffer sebelum kirim JSON
        
        $id = $_GET['id'];
        
        // Pastikan model dipanggil dengan benar
        // (Asumsi method getHistoryStok sudah ada di model Transaksi dari langkah sebelumnya)
        $data = $this->model->getHistoryStok($id);
        
        header('Content-Type: application/json');
        
        // Kirim array kosong jika data null/false agar JS tidak error
        echo json_encode($data ?: []); 
        exit;
    }
}
?>