<?php
// Pastikan core/DB.php sudah ada dan dimuat oleh Autoloader
// Class DB memiliki Singleton untuk koneksi PDO

abstract class Model {
    
    protected $db;
    protected $table; // Nama tabel harus didefinisikan di setiap Model anak

    public function __construct() {
        // Mendapatkan instance koneksi PDO dari class DB
        $this->db = DB::getInstance()->getConnection();
        
        // Asumsi: Nama class anak (e.g., UserModel) sama dengan nama tabel (user)
        // Jika tidak, harus didefinisikan secara eksplisit di class anak
        if (empty($this->table)) {
            $this->table = strtolower(str_replace('Model', '', get_class($this)));
        }
    }

    /**
     * Mengambil semua record dari tabel
     * @return array
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil record berdasarkan ID
     * @param int $id ID record
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id_{$this->table} = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Metode dasar seperti insert(), update(), dan delete() akan ditambahkan
    // di kemudian hari, namun kita fokus pada getAll() dan getById() saat ini.
}
?>