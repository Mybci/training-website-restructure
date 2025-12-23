<?php
require 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Unauthorized']); exit; }
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['lesson_id']) || !isset($input['action'])) { http_response_code(400); echo json_encode(['error'=>'Bad request']); exit; }
$user_id = $_SESSION['user_id'];
$lesson_id = (int)$input['lesson_id'];
$action = $input['action'];
if ($action === 'mark') {
    $stmt = $conn->prepare('INSERT IGNORE INTO lesson_progress (user_id, lesson_id) VALUES (?,?)');
    $stmt->bind_param('ii',$user_id,$lesson_id); $stmt->execute();
    echo json_encode(['ok'=>true]);
    exit;
} elseif ($action === 'unmark') {
    $stmt = $conn->prepare('DELETE FROM lesson_progress WHERE user_id=? AND lesson_id=?');
    $stmt->bind_param('ii',$user_id,$lesson_id); $stmt->execute();
    echo json_encode(['ok'=>true]);
    exit;
} else {
    http_response_code(400); echo json_encode(['error'=>'Invalid action']); exit;
}
?>