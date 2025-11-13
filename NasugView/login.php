<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $conn->real_escape_string($data["username"]);
$password = $data["password"];

$sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        echo json_encode([
            "success" => true,
            "user" => [
                "id" => $user["id"],
                "email" => $user["email"],
                "username" => $user["username"],
                "role" => $user["role"],
                "fname" => $user["fname"],
                "lname" => $user["lname"],
                "image" => $user["image"],
                "cover" => $user["cover"],
                "business_permit" => $user["business_permit"],
                "mayors_permit" => $user["mayors_permit"],
                "age" => $user["age"],
                "gender" => $user["gender"],
                "address" => $user["address"],
                "phone" => $user["phone"]
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Incorrect password."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User not found."]);
}

$conn->close();
?>