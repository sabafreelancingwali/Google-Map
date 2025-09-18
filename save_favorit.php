<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$name = trim($input['name'] ?? '');
$lat = (float)($input['lat'] ?? 0);
$lng = (float)($input['lng'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

if (!empty($name) && $lat != 0 && $lng != 0) {
    $stmt = $conn->prepare("INSERT INTO favorites (user_id, name, lat, lng) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isdd", $user_id, $name, $lat, $lng);
    if ($stmt->execute()) {
        http_response_code(200);
    } else {
        error_log("Save favorite error: " . $stmt->error);
        http_response_code(500);
    }
    $stmt->close();
} else {
    http_response_code(400);
}
$conn->close();
?>