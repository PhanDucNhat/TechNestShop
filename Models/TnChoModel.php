<?php
// PROJECT_ROOT/MVC/Models/TnChoModel.php
require_once 'connection.php';

class TnChoModel {
    private $conn;

    public function __construct() {
        $db = new connection();
        $this->conn = $db->conn;
    }

    // Thêm câu hỏi chưa có trả lời vào tn_cho
    public function addPending($id_ndchat, $cauhoi) {
        $stmt = $this->conn->prepare("INSERT INTO tn_cho (id_ndchat, cauhoi) VALUES (?, ?)");
        $stmt->bind_param("is", $id_ndchat, $cauhoi);
        $stmt->execute();
        $stmt->close();
    }

    // (tùy chọn) Lấy danh sách câu hỏi chờ trả lời
    public function getPending($limit = 50) {
        $res = $this->conn->query("SELECT * FROM tn_cho WHERE trangthai = 1 ORDER BY tg_hoi DESC LIMIT $limit");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
}
