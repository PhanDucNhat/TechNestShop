<?php
header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/../Models/ChatModel.php';
require_once __DIR__ . '/../Models/MessageModel.php';
require_once __DIR__ . '/../Models/FaqModel.php';
require_once __DIR__ . '/../Models/TnChoModel.php';

$COHERE_APIKEY = 'qWloD2bVNM2oluBpqSjCNrvlC4odNo1hBQ61ZExy';

$chatM = new ChatModel();
$msgM  = new MessageModel();
$faqM  = new FaqModel();
$choM  = new TnChoModel();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok'=>0, 'reply'=>'Method not allowed']);
    exit;
}

$inp = trim($_POST['message'] ?? '');
if ($inp === '') {
    echo json_encode(['ok'=>0, 'reply'=>'Vui lòng nhập nội dung.']);
    exit;
}

if (!isset($_SESSION['phien'])) {
    $_SESSION['phien'] = uniqid('chat_');
    $chatM->createSession($_SESSION['phien']);
}
$phien = $_SESSION['phien'];
$id_ndchat = $chatM->getSessionId($phien);

if (!$id_ndchat) {
    $chatM->createSession($phien);
    $id_ndchat = $chatM->getSessionId($phien);
}

$msgM->save($id_ndchat, 'user', $inp);

$answer = $faqM->findAnswer($inp);
if ($answer) {
    $msgM->save($id_ndchat, 'bot', $answer);
    echo json_encode(['ok'=>1, 'reply'=>$answer]);
    exit;
}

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
if (!$reply) $reply = "Cảm ơn bạn, câu hỏi đã được gửi tới bộ phận hỗ trợ. Nhân viên cửa hàng sẽ sớm phản hồi lại ạ.";

$msgM->save($id_ndchat, 'bot', $reply);
$choM->addPending($id_ndchat, $inp);

echo json_encode(['ok'=>1, 'reply'=>$reply]);
exit;
