<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Pelanggan Panel'; ?> | Apt Maintenance</title>
    <style>
        /* Global Styles (Disederhanakan untuk tampilan pelanggan) */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f7f6; }
        .main-wrapper { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .nav-bar { background-color: #3498db; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; color: white; }
        .nav-bar h3 { margin: 0; font-size: 1.2em; }
        .nav-bar a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; transition: background-color 0.3s; }
        .nav-bar a:hover { background-color: #2980b9; }
        .nav-links { display: flex; gap: 10px; }
        .page-header { color: #3498db; margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php 
        $userName = SessionManager::get('user_name');
    ?>
    <div class="main-wrapper">
        <div class="nav-bar">
            <h3>Halo, <?php echo $userName; ?>!</h3>
            <div class="nav-links">
                <a href="/public/pelanggan/komplain-baru">Ajukan Komplain</a>
                <a href="/public/pelanggan/riwayat">Riwayat Komplain</a>
                <a href="/public/logout">Logout</a>
            </div>
        </div>
        
        <h1 class="page-header"><?php echo $title ?? 'Halaman Pelanggan'; ?></h1>
        
        <div id="page-content">
            <?php echo $page_content; ?>
        </div>
        
    </div>
</body>
</html>