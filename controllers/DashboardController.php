<?php
include_once 'models/Barang.php';
include_once 'models/Vendor.php';
include_once 'models/Satuan.php';
include_once 'models/Margin.php';
include_once 'models/Role.php';
include_once 'models/User.php';

class DashboardController {
    private $db;
    private $barangModel;
    private $vendorModel;
    private $satuanModel;
    private $marginModel;
    private $roleModel;
    private $userModel;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        $this->barangModel = new Barang($this->db);
        $this->vendorModel = new Vendor($this->db);
        $this->satuanModel = new Satuan($this->db);
        $this->marginModel = new Margin($this->db);
        $this->roleModel = new Role($this->db);
        $this->userModel = new User($this->db);
    }

    public function index() {
        $countBarang = $this->barangModel->countAll();
        $countVendor = $this->vendorModel->countAll();
        $countSatuan = $this->satuanModel->countAll();
        $countUser   = $this->userModel->countAll();
        $countRole   = $this->roleModel->countAll();
        $countMargin = $this->marginModel->countAll();

        require_once 'views/dashboard/index.php';
    }

    public function barang() {
        // Handle POST Request (Create / Update)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'jenis' => $_POST['jenis'],
                'nama' => $_POST['nama'],
                'idsatuan' => $_POST['idsatuan'],
                'status' => $_POST['status'],
                'harga' => $_POST['harga_satuan']
            ];

            if (isset($_POST['idbarang']) && !empty($_POST['idbarang'])) {
                // UPDATE
                $data['idbarang'] = $_POST['idbarang'];
                if ($this->barangModel->update($data)) {
                    $_SESSION['flash_message'] = "Data Barang berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal memperbarui data!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                // CREATE
                if ($this->barangModel->create($data)) {
                    $_SESSION['flash_message'] = "Barang baru berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah data!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            // Redirect back to avoid resubmission
            header("Location: index.php?page=barang");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->barangModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "Data berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal menghapus (mungkin data sedang digunakan di transaksi)!";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=barang");
            exit;
        }

        // Handle View (Read)
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        if ($filter == 'active') {
            $data_barang = $this->barangModel->getActive();
        } else {
            $data_barang = $this->barangModel->getAll();
        }

        $data_satuan = $this->satuanModel->getAll();
        
        // Kita kirim variabel $filter ke view untuk status checkbox
        require_once 'views/master/barang.php';
    }

    // ================= MASTER VENDOR =================
    public function vendor() {
        // Handle POST Request (Create / Update)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_vendor' => $_POST['nama_vendor'],
                'badan_hukum' => $_POST['badan_hukum'],
                'status' => $_POST['status']
            ];

            if (isset($_POST['idvendor']) && !empty($_POST['idvendor'])) {
                $data['idvendor'] = $_POST['idvendor'];
                if ($this->vendorModel->update($data)) {
                    $_SESSION['flash_message'] = "Vendor berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal memperbarui vendor!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                if ($this->vendorModel->create($data)) {
                    $_SESSION['flash_message'] = "Vendor berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah vendor!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            header("Location: index.php?page=vendor");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->vendorModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "Vendor berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal menghapus vendor!";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=vendor");
            exit;
        }

        // Handle View (Read) dengan filter
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        if ($filter == 'active') {
            $data_vendor = $this->vendorModel->getActive();
        } else {
            $data_vendor = $this->vendorModel->getAll();
        }

        require_once 'views/master/vendor.php';
    }

    // ================= MASTER SATUAN =================
    public function satuan() {
        // Handle POST (Create / Update)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_satuan' => $_POST['nama_satuan'],
                'status' => $_POST['status']
            ];

            if (isset($_POST['idsatuan']) && !empty($_POST['idsatuan'])) {
                // Edit
                $data['idsatuan'] = $_POST['idsatuan'];
                if ($this->satuanModel->update($data)) {
                    $_SESSION['flash_message'] = "Satuan berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal memperbarui satuan!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                // Baru
                if ($this->satuanModel->create($data)) {
                    $_SESSION['flash_message'] = "Satuan baru berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah satuan!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            header("Location: index.php?page=satuan");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->satuanModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "Satuan berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal hapus (Data sedang dipakai)!";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=satuan");
            exit;
        }

        // Handle View (Read) dengan filter
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        if ($filter == 'active') {
            $data_satuan = $this->satuanModel->getActive();
        } else {
            $data_satuan = $this->satuanModel->getAll();
        }

        require_once 'views/master/satuan.php';
    }

    // ================= MASTER MARGIN PENJUALAN =================
    public function margin() {
        // Handle POST (Create/Update)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'persen' => $_POST['persen'],
                'status' => $_POST['status'],
                'iduser' => $_SESSION['user_session']['iduser'] // Ambil dari sesi login
            ];

            if (isset($_POST['idmargin_penjualan']) && !empty($_POST['idmargin_penjualan'])) {
                $data['idmargin_penjualan'] = $_POST['idmargin_penjualan'];
                if ($this->marginModel->update($data)) {
                    $_SESSION['flash_message'] = "Margin berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal memperbarui margin!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                if ($this->marginModel->create($data)) {
                    $_SESSION['flash_message'] = "Margin baru berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah margin!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            header("Location: index.php?page=margin");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->marginModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "Data margin berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal menghapus margin!";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=margin");
            exit;
        }

        // Handle View (Read) dengan filter
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        if ($filter == 'active') {
            $data_margin = $this->marginModel->getActive();
        } else {
            $data_margin = $this->marginModel->getAll();
        }

        require_once 'views/master/margin.php';
    }

    // ================= MASTER ROLE =================
    public function role() {
        // Handle Create / Update
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_role = $_POST['nama_role'];
            
            if (!empty($_POST['idrole'])) {
                // UPDATE
                if ($this->roleModel->update($_POST['idrole'], $nama_role)) {
                    $_SESSION['flash_message'] = "Role berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal update role!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                // CREATE
                if ($this->roleModel->create($nama_role)) {
                    $_SESSION['flash_message'] = "Role baru berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah role!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            header("Location: index.php?page=role");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->roleModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "Role berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal hapus! Role sedang digunakan oleh User.";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=role");
            exit;
        }

        $data_role = $this->roleModel->getAll();
        require_once 'views/master/role.php';
    }

    // ================= MASTER USER =================
    public function user() {
        // Handle POST (Create/Update)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'username' => $_POST['username'],
                'idrole' => $_POST['idrole'],
                'password' => $_POST['password'] // Password plain text sesuai database seed
            ];

            if (isset($_POST['iduser']) && !empty($_POST['iduser'])) {
                // Update
                $data['iduser'] = $_POST['iduser'];
                if ($this->userModel->update($data)) {
                    $_SESSION['flash_message'] = "User berhasil diperbarui!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal memperbarui user!";
                    $_SESSION['flash_type'] = "danger";
                }
            } else {
                // Create
                if ($this->userModel->create($data)) {
                    $_SESSION['flash_message'] = "User baru berhasil ditambahkan!";
                    $_SESSION['flash_type'] = "success";
                } else {
                    $_SESSION['flash_message'] = "Gagal menambah user!";
                    $_SESSION['flash_type'] = "danger";
                }
            }
            header("Location: index.php?page=user");
            exit;
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            if ($this->userModel->delete($_GET['delete_id'])) {
                $_SESSION['flash_message'] = "User berhasil dihapus!";
                $_SESSION['flash_type'] = "success";
            } else {
                $_SESSION['flash_message'] = "Gagal menghapus user!";
                $_SESSION['flash_type'] = "danger";
            }
            header("Location: index.php?page=user");
            exit;
        }

        // Handle View
        $data_user = $this->userModel->getAllUsers();
        $data_role = $this->roleModel->getAll();
        require_once 'views/master/user.php';
    }
}
?>