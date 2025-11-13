<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

if (!isset($_GET['id'])) {
    echo json_encode(["success" => false, "message" => "No user ID provided."]);
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM users WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode(["success" => true, "user" => $user]);
} else {
    echo json_encode(["success" => false, "message" => "User not found."]);
}

$conn->close();
?>
