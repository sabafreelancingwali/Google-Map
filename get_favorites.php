<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$user_id = (int)$_SESSION['user_id'];  // Cast to int for safety
$stmt = $conn->prepare("SELECT id, name, lat, lng FROM favorites WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row;
}
$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($favorites);
?>