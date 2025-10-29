<?php
require_once("MVC/models/chatbot.php");
class ChatbotAdminController
{
    var $chatbot_model;
    public function __construct()
    {
        $this->chatbot_model = new chatbot();
    }
    public function list()
    {
        $data = $this->chatbot_model->All();
        require_once("MVC/Views/Admin/index.php");
    }
    
    public function add()
    {
        require_once("MVC/Views/Admin/index.php");
    }

    public function store()
    {
        $data = array(
            'cauhoi' => $_POST['cauhoi'],
            'traloi' => $_POST['traloi'],
            'tukhoa' => $_POST['tukhoa'],
        );

        $this->chatbot_model->store($data);

        setcookie('msg', 'Thêm mới thành công', time() + 2);
        header('Location: ?mod=chatbot&act=list');
    }

    public function edit()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : 1;
        $data = $this->chatbot_model->find($id);
        require_once("MVC/Views/Admin/index.php");
    }
    public function update()
    {
        $data = array(
            'id_faq' => $_POST['id_faq'],
            'cauhoi' =>    $_POST['cauhoi'],
            'traloi'  =>   $_POST['traloi'],
            'tukhoa' => $_POST['tukhoa']
        );
        foreach ($data as $key => $value) {
            if (strpos($value, "'") != false) {
                $value = str_replace("'", "\'", $value);
                $data[$key] = $value;
            }
        }
        $this->chatbot_model->update($data);
        setcookie('msg', 'Cập nhật thành công', time() + 2);
        header('Location: ?mod=chatbot');
        exit();
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->chatbot_model->delete($id);
        header('Location: ?mod=chatbot');
        exit();
    }
    
    // Hiển thị danh sách câu hỏi người dùng gửi mà FAQ chưa có câu trả lời (tn_cho.trangthai = 0)
    public function pending()
    {
        require_once("MVC/Models/connection.php");
        $db = new Connection();
        $conn = $db->conn;

        $sql = "SELECT tc.id_tncho, tc.id_ndchat, tc.cauhoi, tc.tg_hoi, nc.ten AS ten_nguoi_hoi
                FROM tn_cho tc
                JOIN nd_chat nc ON nc.id_ndchat = tc.id_ndchat
                WHERE tc.trangthai = 0
                ORDER BY tc.tg_hoi DESC";
        $res = $conn->query($sql);
        $data = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

        require_once("MVC/Views/Admin/index.php");
    }

    // Admin gửi phản hồi: lưu vào tin_nhan, cập nhật tn_cho, tùy chọn thêm vào FAQ
    public function reply()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?mod=chatbot&act=pending');
            return;
        }

        $id_tncho = intval($_POST['id_tncho'] ?? 0);
        $id_ndchat = intval($_POST['id_ndchat'] ?? 0);
        $traloi    = trim($_POST['traloi'] ?? '');
        $add_to_faq = isset($_POST['add_to_faq']);

        if ($id_tncho <= 0 || $id_ndchat <= 0 || $traloi === '') {
            setcookie('msg', 'Thiếu dữ liệu phản hồi.', time() + 2);
            header('Location: ?mod=chatbot&act=pending');
            return;
        }

        require_once("MVC/Models/connection.php");
        $db = new Connection();
        $conn = $db->conn;
        $conn->begin_transaction();

        try {
            // Lưu tin nhắn admin
            $stmt = $conn->prepare("INSERT INTO tin_nhan (id_ndchat, nguoi_gui, noidung) VALUES (?, 'admin', ?)");
            $stmt->bind_param("is", $id_ndchat, $traloi);
            $stmt->execute();
            $id_tn_traloi = $stmt->insert_id;
            $stmt->close();

            // Lấy id_admin từ session (nếu có)
            session_start();
            $id_admin = isset($_SESSION['login']['MaND']) ? intval($_SESSION['login']['MaND']) : null;

            // Cập nhật trạng thái tn_cho
            if ($id_admin) {
                $stmt2 = $conn->prepare("UPDATE tn_cho SET trangthai = 1, id_admin = ?, id_tn_traloi = ?, tg_traloi = NOW() WHERE id_tncho = ?");
                $stmt2->bind_param("iii", $id_admin, $id_tn_traloi, $id_tncho);
            } else {
                $stmt2 = $conn->prepare("UPDATE tn_cho SET trangthai = 1, id_tn_traloi = ?, tg_traloi = NOW() WHERE id_tncho = ?");
                $stmt2->bind_param("ii", $id_tn_traloi, $id_tncho);
            }
            $stmt2->execute();
            $stmt2->close();

            // (Tùy chọn) Thêm vào FAQ: lấy câu hỏi gốc từ tn_cho
            if ($add_to_faq) {
                $q = $conn->prepare("SELECT cauhoi FROM tn_cho WHERE id_tncho = ?");
                $q->bind_param("i", $id_tncho);
                $q->execute();
                $rs = $q->get_result();
                $row = $rs->fetch_assoc();
                $q->close();

                if ($row && !empty($row['cauhoi'])) {
                    $cauhoi = $row['cauhoi'];
                    $stmt3 = $conn->prepare("INSERT INTO faq (cauhoi, traloi, tukhoa) VALUES (?, ?, NULL)");
                    $stmt3->bind_param("ss", $cauhoi, $traloi);
                    $stmt3->execute();
                    $stmt3->close();
                }
            }

            $conn->commit();
            setcookie('msg', 'Đã gửi phản hồi.', time() + 2);
        } catch (Exception $e) {
            $conn->rollback();
            setcookie('msg', 'Lỗi khi gửi phản hồi.', time() + 2);
        }

        header('Location: ?mod=chatbot&act=pending');
    }

    // Lịch sử chat: danh sách phiên và chi tiết theo id_ndchat
    public function history()
    {
        require_once("MVC/Models/connection.php");
        $db = new Connection();
        $conn = $db->conn;

        $id_ndchat = isset($_GET['id_ndchat']) ? intval($_GET['id_ndchat']) : 0;
        if ($id_ndchat > 0) {
            $stmt = $conn->prepare("SELECT nguoi_gui, noidung, thoigian FROM tin_nhan WHERE id_ndchat = ? ORDER BY thoigian ASC");
            $stmt->bind_param("i", $id_ndchat);
            $stmt->execute();
            $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $res = $conn->query("SELECT id_ndchat, ten, email, ngay_tao FROM nd_chat ORDER BY ngay_tao DESC");
            $users = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        require_once("MVC/Views/Admin/index.php");
    }
}