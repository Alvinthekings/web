<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'db.php'; // your DB connection

$category = $_GET['category'] ?? '';

if (!$category) {
    echo json_encode(['success' => false, 'message' => 'Category required']);
    exit;
}

// Select the correct column (negativetag)
$stmt = $conn->prepare("SELECT tag FROM negative_tags WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();

$tags = [];
while ($row = $result->fetch_assoc()) {
    $tags[] = $row['tag']; // match the column name
}

// Close statement and connection
$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'tags' => $tags]);
