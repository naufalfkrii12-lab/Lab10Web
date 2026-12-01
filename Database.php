<?php
/**
 * Class library Database (MySQLi).
 * Semua operasi yang menerima input memakai prepared statement.
 * Nama tabel dibatasi whitelist dan nama kolom divalidasi, karena
 * identifier tidak dapat dijadikan parameter prepared statement.
 */
class Database
{
    protected $conn;

    /** Tabel yang boleh diakses oleh method generik. */
    protected $allowedTables = ["users", "kategori", "artikel"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- Helper internal ---------- */

    private function table($table)
    {
        if (!in_array($table, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`" . $table . "`";
    }

    private function column($name)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', (string)$name)) {
            throw new InvalidArgumentException("Nama kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function whereClause(array $where)
    {
        if (empty($where)) return "";
        $parts = [];
        foreach (array_keys($where) as $col) {
            $parts[] = $this->column($col) . " = ?";
        }
        return " WHERE " . implode(" AND ", $parts);
    }

    /* ---------- Query umum ---------- */

    /**
     * Menjalankan SQL. Jika $params diisi, memakai prepared statement
     * (gunakan tanda ? sebagai placeholder).
     * Mengembalikan mysqli_result untuk SELECT, true untuk query lain.
     */
    public function query($sql, array $params = [])
    {
        if (empty($params)) {
            return $this->conn->query($sql);
        }
        $stmt = $this->conn->prepare($sql);
        $types = "";
        foreach ($params as $p) {
            $types .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
        }
        $stmt->bind_param($types, ...array_values($params));
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        return $result === false ? true : $result;
    }

    /** SELECT * dari tabel dengan kondisi sama-dengan (AND) dan urutan opsional. */
    public function get($table, array $where = [], $orderBy = null)
    {
        $sql = "SELECT * FROM " . $this->table($table) . $this->whereClause($where);
        if ($orderBy !== null) {
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*( (ASC|DESC))?$/i', $orderBy)) {
                throw new InvalidArgumentException("ORDER BY tidak valid.");
            }
            $sql .= " ORDER BY " . $orderBy;
        }
        $result = $this->query($sql, array_values($where));
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Mengambil satu baris berdasarkan id. */
    public function find($table, $id)
    {
        $rows = $this->get($table, ["id" => (int)$id]);
        return $rows[0] ?? null;
    }

    public function insert($table, array $data)
    {
        $cols = array_map([$this, "column"], array_keys($data));
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->table($table)
             . " (" . implode(", ", $cols) . ") VALUES (" . $marks . ")";
        return $this->query($sql, array_values($data));
    }

    public function update($table, array $data, array $where)
    {
        if (empty($where)) throw new InvalidArgumentException("Kondisi update wajib diisi.");
        $set = [];
        foreach (array_keys($data) as $col) {
            $set[] = $this->column($col) . " = ?";
        }
        $sql = "UPDATE " . $this->table($table) . " SET " . implode(", ", $set)
             . $this->whereClause($where);
        return $this->query($sql, array_merge(array_values($data), array_values($where)));
    }

    public function delete($table, array $where)
    {
        if (empty($where)) throw new InvalidArgumentException("Kondisi delete wajib diisi.");
        $sql = "DELETE FROM " . $this->table($table) . $this->whereClause($where);
        return $this->query($sql, array_values($where));
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    /* ---------- Method khusus (users) ---------- */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- Method khusus (artikel) ---------- */

    public function getArtikel()
    {
        $sql = "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
                FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
                ORDER BY a.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function close()
    {
        $this->conn->close();
    }
}
