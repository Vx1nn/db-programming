<?php
include_once 'models/User.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        $this->userModel = new User($this->db);
    }

    public function login() {
        // Jika sudah login, lempar ke dashboard
        if (isset($_SESSION['user_session'])) {
            header("Location: index.php?page=dashboard");
            exit;
        }

        // Proses Form Submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->userModel->login($username, $password);

            if ($user) {
                // Set Session
                $_SESSION['user_session'] = $user;
                
                // Set Flash Message Sukses
                $_SESSION['flash_message'] = "Selamat datang, " . $user['username'] . "!";
                $_SESSION['flash_type'] = "success";

                header("Location: index.php?page=dashboard");
            } else {
                // Set Flash Message Gagal
                $_SESSION['flash_message'] = "Username atau Password salah!";
                $_SESSION['flash_type'] = "danger";
                header("Location: index.php?page=login");
            }
            exit;
        }

        // Tampilkan View Login
        require_once 'views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        session_start();
        $_SESSION['flash_message'] = "Anda berhasil logout.";
        $_SESSION['flash_type'] = "info";
        header("Location: index.php"); // Kembali ke Landing Page
        exit;
    }

    // Middleware sederhana untuk cek login di halaman lain
    public static function checkLogin() {
        if (!isset($_SESSION['user_session'])) {
            header("Location: index.php?page=login");
            exit;
        }
    }
}
?>