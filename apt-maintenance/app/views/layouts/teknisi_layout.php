<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Tugas Harian'; ?> | Apt Maintenance</title>
    <style>
        /* Global Styles (Sama seperti Admin, hanya warna sidebar bisa dibedakan jika mau) */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; }
        .main-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #1abc9c; color: white; padding: 20px 0; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar h3 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #2ecc71; padding-bottom: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { display: block; padding: 12px 20px; text-decoration: none; color: #ecf0f1; border-left: 5px solid transparent; transition: all 0.3s; }
        .sidebar ul li a:hover { background-color: #16a085; border-left: 5px solid #e67e22; }
        .main-content { flex-grow: 1; padding: 20px; }
        .header { background-color: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .header .user-info { font-weight: bold; color: #34495e; }
        .btn-logout { background-color: #e74c3c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9em; transition: background-color 0.3s; }
        .btn-logout:hover { background-color: #c0392b; }
        .page-header { color: #1abc9c; margin-top: 0; border-bottom: 2px solid #1abc9c; padding-bottom: 10px; margin-bottom: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php 
        $userName = SessionManager::get('user_name');
        $userRole = SessionManager::get('user_role');
    ?>
    <div class="main-wrapper">
        <div class="sidebar">
            <h3>PANEL <?php echo strtoupper($userRole); ?></h3>
            <p style="text-align: center; font-size: 0.8em; color: #d0f0e8; margin-bottom: 20px;"><?php echo $userName; ?></p>
            <ul>
                <li><a href="/public/teknisi/tugas-harian">Tugas Harian</a></li>
                <li><a href="/public/teknisi/komplain-masuk">Komplain Masuk</a></li>
                <li><a href="/public/teknisi/riwayat-kerja">Riwayat Kerja</a></li>
                <li><a href="/public/logout">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="header">
                <div class="user-info">Selamat Datang, <?php echo $userRole; ?>!</div>
                <a href="/public/logout" class="btn-logout">Logout</a>
            </div>
            
            <h1 class="page-header"><?php echo $title ?? 'Halaman Tugas'; ?></h1>
            
            <div id="page-content">
                <?php echo $page_content; ?>
            </div>
            
        </div>
    </div>
</body>
</html>