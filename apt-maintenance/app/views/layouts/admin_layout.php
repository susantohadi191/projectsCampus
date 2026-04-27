<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Dashboard'; ?> | Apt Maintenance</title>
    <style>
        /* Global Styles untuk Layout */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; }
        .main-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; padding: 20px 0; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar h3 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #4a627d; padding-bottom: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { display: block; padding: 12px 20px; text-decoration: none; color: #ecf0f1; border-left: 5px solid transparent; transition: all 0.3s; }
        .sidebar ul li a:hover { background-color: #34495e; border-left: 5px solid #007bff; }
        .main-content { flex-grow: 1; padding: 20px; }
        .header { background-color: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .header .user-info { font-weight: bold; color: #34495e; }
        .btn-logout { background-color: #e74c3c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9em; transition: background-color 0.3s; }
        .btn-logout:hover { background-color: #c0392b; }
        .page-header { color: #007bff; margin-top: 0; border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php 
        // Ambil data sesi (sudah dijamin ada karena ada cek di Controller)
        $userName = SessionManager::get('user_name');
    ?>
    <div class="main-wrapper">
        <div class="sidebar">
            <h3>SUPER ADMIN PANEL</h3>
            <p style="text-align: center; font-size: 0.8em; color: #95a5a6; margin-bottom: 20px;"><?php echo $userName; ?></p>
            <ul>
                <li><a href="/public/admin/dashboard">Dashboard</a></li>
                <li><a href="/public/admin/user-management">Manajemen Pengguna</a></li>
                <li><a href="/public/admin/laporan">Laporan Komprehensif</a></li>
                <li><a href="/public/logout">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <div class="user-info">Selamat Datang, Admin!</div>
                <a href="/public/logout" class="btn-logout">Logout</a>
            </div>
            
            <h1 class="page-header"><?php echo $title ?? 'Halaman'; ?></h1>
            
            <!-- Konten Spesifik Halaman (dari view anak) Disisipkan di sini -->
            <div id="page-content">
                <?php echo $page_content; ?>
            </div>
            
        </div>
    </div>
</body>
</html>