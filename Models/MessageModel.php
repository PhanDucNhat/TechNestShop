<?php
// PROJECT_ROOT/MVC/Models/MessageModel.php
require_once 'connection.php';

class MessageModel {
    private $conn;

    public function __construct() {
        $db = new connection();
        $this->conn = $db->conn;
    }

    // Lưu tin nhắn
    public function save($id_ndchat, $nguoi_gui, $noidung) {
        $stmt = $this->conn->prepare("INSERT INTO tin_nhan (id_ndchat, nguoi_gui, noidung) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id_ndchat, $nguoi_gui, $noidung);
        $stmt->execute();
        $stmt->close();
    }

    // (tùy chọn) Lấy danh sách tin nhắn theo phiên chat
    public function getMessages($id_ndchat) {
        $stmt = $this->conn->prepare("SELECT * FROM tin_nhan WHERE id_ndchat = ? ORDER BY thoigian ASC");
        $stmt->bind_param("i", $id_ndchat);
        $stmt->execute();
        $res = $stmt->get_result();
        $messages = $res->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $messages;
    }
}
