<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

$id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';

if (!$id && !$name) {
    echo json_encode(["success" => false, "message" => "No business identifier provided"]);
    exit;
}

if ($id) {
    $sql = "SELECT id, name, image_url, address, category, rating, latitude, longitude, phone, hours 
            FROM businesses WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
} else {
    $sql = "SELECT id, name, image_url, address, category, rating, latitude, longitude, phone, hours 
            FROM businesses WHERE name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);
}

$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $row["image_url"] = "http://192.168.0.169/NasugView/" . $row["image_url"];
    $row["rating"] = (float) $row["rating"];

    echo json_encode(["success" => true, "business" => $row]);
} else {
    echo json_encode(["success" => false, "message" => "Business not found"]);
}
?>
