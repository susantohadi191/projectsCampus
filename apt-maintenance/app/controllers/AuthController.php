<?php
// Pastikan Controller.php dimuat oleh Autoloader
class AuthController extends controller {
    
    private $userModel;

    public function __construct() {
        // Asumsi: UserModel sudah ada dan dimuat oleh Autoloader
        $this->userModel = new UserModel(); 
    }

    // 1. Tampilkan Halaman Login
    public function login() {
        if (SessionManager::isLoggedIn()) {
             $this->redirectToDashboard(SessionManager::getUserRole());
        }
        $this->loadView('auth/login');
    }

    // 2. Proses Submit Login (POST request)
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email); // Harus dibuat di UserModel

        if ($user && password_verify($password, $user['password'])) {
            // Login Berhasil, Set Sesi
            SessionManager::set('is_logged_in', true);
            SessionManager::set('user_id', $user['id_user']);
            SessionManager::set('user_role', $user['role']);
            SessionManager::set('user_name', $user['nama']);

            // Redirect berdasarkan peran (Authorization)
            $this->redirectToDashboard($user['role']);
        } else {
            // Login Gagal
            $this->loadView('auth/login', null, ['error' => 'Email atau Password salah.']);
        }
    }

    // 3. Logout
    public function logout() {
        SessionManager::destroy();
        $this->redirect('login');
    }

    // Fungsi Pembantu untuk Redirect Dashboard
    private function redirectToDashboard($role) {
        switch ($role) {
            case 'Super Admin':
                $this->redirect('admin/dashboard');
                break;
            case 'Teknisi':
            case 'Kebersihan':
                $this->redirect('teknisi/tugas-harian');
                break;
            case 'Pelanggan':
                $this->redirect('pelanggan/komplain-baru');
                break;
            default:
                $this->redirect('login');
                break;
        }
    }
}
?>