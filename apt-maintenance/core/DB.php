<?php
/**
 * Class DB (Singleton Pattern)
 * Digunakan untuk koneksi tunggal ke database menggunakan PDO.
 */
class DB {
    private static $instance = null;
    private $pdo;

    // Konstruktor disembunyikan agar hanya bisa diakses via getInstance()
    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (\PDOException $e) {
            // Hentikan aplikasi jika koneksi gagal
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    // Metode statis untuk mendapatkan instance koneksi (Singleton)
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new DB();
        }
        return self::$instance;
    }

    // Metode untuk mendapatkan objek PDO
    public function getConnection() {
        return $this->pdo;
    }
}
?>