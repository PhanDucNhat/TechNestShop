<?php
// PROJECT_ROOT/MVC/Models/FaqModel.php
require_once 'connection.php';

class FaqModel {
    private $conn;

    public function __construct() {
        $db = new connection();
        $this->conn = $db->conn;
    }

    // Tìm câu trả lời từ FAQ
    public function findAnswer($message) {
        $msg = strtolower($message);
        $msg = $this->conn->real_escape_string($msg);

        $sql = "SELECT traloi FROM faq 
                WHERE LOWER(tukhoa) LIKE '%$msg%' 
                   OR LOWER(cauhoi) LIKE '%$msg%' 
                ORDER BY id_faq DESC LIMIT 1";

        $res = $this->conn->query($sql);
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            return $row['traloi'];
        }
        return null;
    }
}
