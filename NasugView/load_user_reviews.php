<?php
header('Content-Type: application/json');
require_once 'db.php'; // Make sure this file connects to your database

if (!isset($_GET['username'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Username is required.'
    ]);
    exit;
}

$username = $_GET['username'];

try {
    $stmt = $conn->prepare("
        SELECT id, business_name, excellent_rating, service_rating, comment, created_at, image_path
        FROM reviews
        WHERE username = ?
        ORDER BY created_at DESC
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    $reviews = [];
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }

    echo json_encode([
        'success' => true,
        'reviews' => $reviews
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
