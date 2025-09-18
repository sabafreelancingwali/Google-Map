<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM favorites WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    if ($stmt->execute()) {
        http_response_code(200);
    } else {
        error_log("Delete favorite error: " . $stmt->error);
        http_response_code(500);
    }
    $stmt->close();
} else {
    http_response_code(400);
}
$conn->close();
?>