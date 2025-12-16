<?php
/**
 * Class Database
 * Deskripsi: Class untuk koneksi dan operasi database
 * Author: Lab10 PHP OOP
 */

class Database {
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $port;
    protected $conn;

    /**
     * Constructor - Inisialisasi koneksi database
     */
    public function __construct() {
        $this->getConfig();
        // Koneksi MySQL dengan port 3307
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name, $this->port);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        
        // Set charset
        $this->conn->set_charset("utf8");
    }

    /**
     * Mengambil konfigurasi database
     */
    private function getConfig() {
        $this->host = '127.0.0.1'; // pakai IP untuk menghindari masalah socket
        $this->user = 'root';
        $this->password = '';
        $this->db_name = 'latihan_oop'; // ganti database sesuai kebutuhan
        $this->port = 3307; // port MySQL sesuai setting XAMPP
    }

    /**
     * Menjalankan query SQL
     * @param string $sql Query SQL
     * @return mysqli_result|bool
     */
    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function get($table, $where = null) {
        if ($where) $where = " WHERE " . $where;
        $sql = "SELECT * FROM " . $table . $where;
        $result = $this->conn->query($sql);
        return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
    }

    public function getAll($table, $where = null, $order = null) {
        $sql = "SELECT * FROM " . $table;
        if ($where) $sql .= " WHERE " . $where;
        if ($order) $sql .= " ORDER BY " . $order;
        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) $data[] = $row;
        }
        return $data;
    }

    public function insert($table, $data) {
        if (is_array($data)) {
            $columns = [];
            $values = [];
            foreach($data as $key => $val) {
                $columns[] = $key;
                $values[] = "'" . $this->conn->real_escape_string($val) . "'";
            }
            $sql = "INSERT INTO $table (" . implode(",", $columns) . ") VALUES (" . implode(",", $values) . ")";
            return $this->conn->query($sql) ? true : false;
        }
        return false;
    }

    public function update($table, $data, $where) {
        if (is_array($data)) {
            $update_value = [];
            foreach($data as $key => $val) {
                $update_value[] = "$key='" . $this->conn->real_escape_string($val) . "'";
            }
            $sql = "UPDATE $table SET " . implode(",", $update_value) . " WHERE " . $where;
            return $this->conn->query($sql) ? true : false;
        }
        return false;
    }

    public function delete($table, $where) {
        $sql = "DELETE FROM $table WHERE $where";
        return $this->conn->query($sql) ? true : false;
    }

    public function count($table, $where = null) {
        $sql = "SELECT COUNT(*) as total FROM $table" . ($where ? " WHERE $where" : "");
        $result = $this->conn->query($sql);
        if ($result) {
            $row = $result->fetch_assoc();
            return (int)$row['total'];
        }
        return 0;
    }

    public function escape($string) {
        return $this->conn->real_escape_string(trim($string));
    }

    public function getLastId() {
        return $this->conn->insert_id;
    }

    public function __destruct() {
        if ($this->conn) $this->conn->close();
    }
}
?>
