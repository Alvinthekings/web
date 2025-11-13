<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data["id"]);
$fname = $conn->real_escape_string($data["fname"]);
$lname = $conn->real_escape_string($data["lname"]);
$gender = $conn->real_escape_string($data["gender"]);
$age = $conn->real_escape_string($data["age"]);
$phone = $conn->real_escape_string($data["phone"]);
$address = $conn->real_escape_string($data["address"]);

$sql = "UPDATE users SET fname='$fname', lname='$lname', gender='$gender', age='$age', phone='$phone', address='$address' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed: " . $conn->error]);
}

$conn->close();
?>

