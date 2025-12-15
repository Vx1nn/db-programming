<?php
session_start();
require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/DashboardController.php';
require_once 'controllers/TransaksiController.php';
// Debugging - tampilkan error detail
error_reporting(E_ALL);
ini_set('display_errors', 1);

$database = new Database();
$db = $database->getConnection();

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';
$act = $_GET['act'] ?? '';

echo "<!-- Debug: page=$page, action=$action -->";

// === ACTION HANDLER ===
if ($action == 'login') {
    $auth = new AuthController($db);
    $auth->login();
    exit;
} elseif ($action == 'logout') {
    $auth = new AuthController($db);
    $auth->logout();
    exit;
}

// Inisialisasi controller di luar blok condition
$authController = new AuthController($db);
$dashboardController = new DashboardController($db);
$transaksiController = new TransaksiController($db);

// === VIEW HANDLER ===
try {
    if ($page == 'home') {
        require_once 'views/landing.php';
    } elseif ($page == 'login') {
        $authController->login();
    } elseif ($page == 'dashboard') {
        AuthController::checkLogin();
        $dashboardController->index();
    } elseif ($page == 'barang') {
        AuthController::checkLogin();
        $dashboardController->barang();
    } elseif ($page == 'vendor') {
        AuthController::checkLogin();
        $dashboardController->vendor();
    } elseif ($page == 'satuan') {
        AuthController::checkLogin();
        $dashboardController->satuan();
    } elseif ($page == 'margin') {
        AuthController::checkLogin();
        $dashboardController->margin();
    } elseif ($page == 'role') {
        AuthController::checkLogin();
        $dashboardController->role();
    } elseif ($page == 'user') {
        AuthController::checkLogin();
        $dashboardController->user();
    
    } // --- TRANSAKSI ---
    elseif ($page == 'pengadaan') {
        AuthController::checkLogin();
        if($action == 'create') {
            $transaksiController->pengadaanCreate();
        } elseif($action == 'save') {
            $transaksiController->pengadaanSave();
        } elseif($action == 'detail_json') {
            $transaksiController->getDetailPengadaanJson();
        } else {
            $transaksiController->pengadaanIndex();
        }
    } elseif ($page == 'penerimaan') {
        AuthController::checkLogin();
        if($action == 'create') {
            $transaksiController->penerimaanCreate();
        } elseif($action == 'save') {
            $transaksiController->penerimaanSave();
        } elseif($action == 'get_items_json') {
            $transaksiController->getPenerimaanItemsJson();
        } elseif($action == 'detail_json') {
            $transaksiController->getDetailPenerimaanJson();
        } else {
            $transaksiController->penerimaanIndex();
        }
    } elseif ($page == 'penjualan') {
        AuthController::checkLogin();
        if($action == 'create') {
            $transaksiController->penjualanCreate();
        } elseif($action == 'save') {
            $transaksiController->penjualanSave();
        } elseif($action == 'detail_json') {
            $transaksiController->getDetailPenjualanJson();
        } else {
            $transaksiController->penjualanIndex();
        }
    
    } // --- LAPORAN ---
    elseif ($page == 'laporan_stok') {
        AuthController::checkLogin();
        if($action == 'history_json') {
            $transaksiController->getHistoryStokJson();
        } else {
            $transaksiController->laporanStok();
        }
    
    } else {
        http_response_code(404);
        echo "Halaman tidak ditemukan";
    }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo "<!-- Error Detail: " . $e->getMessage() . " -->";
    echo "<!-- File: " . $e->getFile() . " Line: " . $e->getLine() . " -->";
    http_response_code(500);
    echo "Terjadi kesalahan sistem: " . $e->getMessage(); // Tampilkan detail error
}
?>