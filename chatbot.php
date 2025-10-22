<?php
header('Content-Type: text/plain');
require_once 'Admin/MVC/Models/connection.php'; // đường dẫn đến file connection của bạn

// Kết nối cơ sở dữ liệu
$db = new connection();
$conn = $db->conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userMessage = trim($_POST['message'] ?? '');

    if (empty($userMessage)) {
        echo "Vui lòng nhập nội dung câu hỏi.";
        exit;
    }

    // ✅ B1: TÌM TRONG BẢNG FAQ (ưu tiên trước)
    $message = strtolower($userMessage);
    $escapedMsg = $conn->real_escape_string($message);

    // So khớp với cột từ khóa hoặc câu hỏi có chứa từ người dùng
    $sql = "
        SELECT * FROM faq 
        WHERE tukhoa LIKE '%$escapedMsg%' 
           OR cauhoi LIKE '%$escapedMsg%' 
        ORDER BY id_faq DESC LIMIT 1
    ";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo $row['traloi']; // ✅ Trả về câu trả lời từ DB
        exit;
    }

    // ✅ B2: KHÔNG CÓ TRONG FAQ → GỌI COHERE
    $apiKey = 'qWloD2bVNM2oluBpqSjCNrvlC4odNo1hBQ61ZExy';
    $data = [
        'model' => 'command',
        'prompt' => $userMessage,
        'max_tokens' => 100,
        'temperature' => 0.7
    ];

    $ch = curl_init('https://api.cohere.ai/v1/generate');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json',
        'Cohere-Version: 2022-12-06'
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $resData = json_decode($response, true);
    $botReply = trim($resData['generations'][0]['text'] ?? '');

    if (!empty($botReply)) {
        echo $botReply;
    } else {
        echo "Hmm, tôi không tìm thấy câu trả lời phù hợp. Thử lại nhé?";
    }

    // ✅ B3 (tùy chọn): Lưu câu hỏi chưa có vào bảng tn_cho để admin xem sau
    $sessionId = session_id() ?: uniqid('chat_', true);
    $checkUser = $conn->prepare("SELECT id_ndchat FROM nd_chat WHERE phien = ?");
    $checkUser->bind_param("s", $sessionId);
    $checkUser->execute();
    $res = $checkUser->get_result();

    if ($res->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO nd_chat (phien, ten) VALUES (?, 'Khách')");
        $stmt->bind_param("s", $sessionId);
        $stmt->execute();
        $id_ndchat = $stmt->insert_id;
    } else {
        $row = $res->fetch_assoc();
        $id_ndchat = $row['id_ndchat'];
    }

    // Lưu câu hỏi vào tn_cho
    $stmt2 = $conn->prepare("INSERT INTO tn_cho (id_ndchat, cauhoi) VALUES (?, ?)");
    $stmt2->bind_param("is", $id_ndchat, $userMessage);
    $stmt2->execute();
}
?>
