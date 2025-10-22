<?php
// PROJECT_ROOT/MVC/Models/ChatModel.php
require_once 'connection.php';

class ChatModel {
    private $conn;

    public function __construct() {
        $db = new connection();
        $this->conn = $db->conn;
    }

    // Tạo phiên chat mới
    public function createSession($phien) {
        $stmt = $this->conn->prepare("INSERT INTO nd_chat (phien) VALUES (?)");
        $stmt->bind_param("s", $phien);
        $stmt->execute();
        $stmt->close();
    }

    // Lấy id_ndchat theo phiên
    public function getSessionId($phien) {
        $stmt = $this->conn->prepare("SELECT id_ndchat FROM nd_chat WHERE phien = ?");
        $stmt->bind_param("s", $phien);
        $stmt->execute();
        $res = $stmt->get_result();
        $id = null;
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $id = $row['id_ndchat'];
        }
        $stmt->close();
        return $id;
    }
}
