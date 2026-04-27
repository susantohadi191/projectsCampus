<?php
// Fungsi Autoloading sementara (akan dipindahkan ke core/Autoloader.php)
spl_autoload_register(function ($class) {
    // Asumsi: Semua Controller berada di app/controllers/
    if (strpos($class, 'Controller') !== false) {
        $file = ROOT_PATH . 'app/controllers/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
    // Tambahkan logika untuk Model di sini nanti
});

// Fungsi utama untuk memproses permintaan
function handleRequest($request) {
    // Definisikan rute-rute aplikasi Anda di sini.
    // Format: 'url_path' => ['ControllerName', 'methodName', 'requiredRole']
    $routes = [
        // Rute Otentikasi
        'login'             => ['AuthController', 'login', null],
        'authenticate'      => ['AuthController', 'authenticate', null],
        'logout'            => ['AuthController', 'logout', null],

        // Rute Super Admin
        'admin/dashboard'   => ['AdminController', 'dashboard', 'Super Admin'],
        // Rute Teknisi/Kebersihan
        'teknisi/tugas-harian' => ['TeknisiController', 'showDailyTasks', 'Teknisi|Kebersihan'],
        // Rute Pelanggan
        'pelanggan/komplain-baru' => ['PelangganController', 'submitForm', 'Pelanggan'],
        'pelanggan/riwayat' => ['PelangganController', 'history', 'Pelanggan'],
    ];

    // Pisahkan URL menjadi segmen (e.g., 'admin/laporan' -> ['admin', 'laporan'])
    $segments = explode('/', $request);
    
    $path = implode('/', array_slice($segments, 0)); 
    
    $routeData = $routes[$path] ?? null;

    if (!$routeData) {
        // Jika rute tidak ditemukan
        http_response_code(404);
        echo "<h1>404 Not Found</h1><p>Rute '{$path}' tidak terdaftar.</p>";
        return;
    }

    list($controllerName, $methodName, $requiredRole) = $routeData;

    // 1. Cek Hak Akses (Authorization)
    if ($requiredRole !== null) {
        if (!SessionManager::isLoggedIn()) {
            (new AuthController())->redirect('login');
            return;
        }

        $userRole = SessionManager::getUserRole();
        
        // Cek jika userRole sesuai dengan salah satu role yang dibutuhkan (Teknisi|Kebersihan)
        if (!in_array($userRole, explode('|', $requiredRole))) {
            http_response_code(403);
            echo "<h1>403 Forbidden</h1><p>Anda tidak memiliki akses ke halaman ini.</p>";
            return;
        }
    }

    // 2. Jalankan Controller dan Method
    // Asumsi: Class Controller sudah dimuat oleh Autoloader
    if (class_exists($controllerName) && method_exists($controllerName, $methodName)) {
        $controller = new $controllerName();
        $controller->$methodName();
    } else {
        http_response_code(500);
        echo "<h1>500 Internal Error</h1><p>Controller atau Method tidak dapat dimuat.</p>";
    }
} 


?>