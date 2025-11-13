<?php
header("Content-Type: application/json");
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$response = ["success" => false, "message" => ""];

if ($data) {
    $date = $data['date'] ?? '';
    $product_id = $data['product_id'] ?? 0;
    $price = $data['price'] ?? 0;
    $quantity = $data['quantity'] ?? 1;
    $earnings = $data['earnings'] ?? 0;
    $visitors_male = $data['visitors_male'] ?? 0;
    $visitors_female = $data['visitors_female'] ?? 0;
    $notes = $data['notes'] ?? '';

    if (!$date || !$product_id) {
        $response['message'] = "Missing required fields.";
        echo json_encode($response);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO shoplogs 
        (date, product_id, price, quantity, earnings, visitors_male, visitors_female, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "siddddds",
        $date,
        $product_id,
        $price,
        $quantity,
        $earnings,
        $visitors_male,
        $visitors_female,
        $notes
    );

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = "Shop log saved successfully.";
    } else {
        $response['message'] = "Database error: " . $stmt->error;
    }

    $stmt->close();
} else {
    $response['message'] = "Invalid JSON data.";
}

$conn->close();
echo json_encode($response);
?>
