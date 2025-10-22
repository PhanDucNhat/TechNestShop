<?php
// PROJECT_ROOT/MVC/Controllers/ChatController.php
header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/../Models/ChatModel.php';
require_once __DIR__ . '/../Models/MessageModel.php';
require_once __DIR__ . '/../Models/FaqModel.php';
require_once __DIR__ . '/../Models/TnChoModel.php';

// Cohere API key (đưa vào Config sẽ tốt hơn)
$COHERE_APIKEY = 'qWloD2bVNM2oluBpqSjCNrvlC4odNo1hBQ61ZExy';

$chatM = new ChatModel();
$msgM  = new MessageModel();
$faqM  = new FaqModel();
$choM  = new TnChoModel();

// Chỉ cho phép POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok'=>0, 'reply'=>'Method not allowed']);
    exit;
}

// Lấy nội dung người dùng
$inp = trim($_POST['message'] ?? '');
if ($inp === '') {
    echo json_encode(['ok'=>0, 'reply'=>'Vui lòng nhập nội dung.']);
    exit;
}

// ===== Quản lý phiên chat =====
if (!isset($_SESSION['phien'])) {
    $_SESSION['phien'] = uniqid('chat_');
    $chatM->createSession($_SESSION['phien']);
}
$phien = $_SESSION['phien'];
$id_ndchat = $chatM->getSessionId($phien);

// Nếu id_ndchat null (lỗi hiếm gặp), tạo lại
if (!$id_ndchat) {
    $chatM->createSession($phien);
    $id_ndchat = $chatM->getSessionId($phien);
}

// ===== Lưu tin nhắn người dùng =====
$msgM->save($id_ndchat, 'user', $inp);

// ===== Tra FAQ =====
$answer = $faqM->findAnswer($inp);
if ($answer) {
    $msgM->save($id_ndchat, 'bot', $answer);
    echo json_encode(['ok'=>1, 'reply'=>$answer]);
    exit;
}

// ===== Không tìm thấy FAQ → gọi Cohere AI =====
$data = [
    'model' => 'command',
    'prompt' => $inp,
    'max_tokens' => 150,
    'temperature' => 0.7
];

$ch = curl_init('https://api.cohere.ai/v1/generate');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $COHERE_APIKEY,
    'Content-Type: application/json',
    'Cohere-Version: 2022-12-06'
]);

$response = curl_exec($ch);
curl_close($ch);
$resData = json_decode($response, true);
$reply = trim($resData['generations'][0]['text'] ?? '');
if (!$reply) $reply = "Cảm ơn bạn, câu hỏi đã được gửi tới bộ phận hỗ trợ.";

// ===== Lưu tin nhắn bot và lưu tn_cho =====
$msgM->save($id_ndchat, 'bot', $reply);
$choM->addPending($id_ndchat, $inp);

// ===== Trả về client =====
echo json_encode(['ok'=>1, 'reply'=>$reply]);
exit;
