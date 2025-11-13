<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db.php";

$response = ["success" => false, "entries" => [], "message" => ""];

try {
    $date = isset($_GET['date']) ? $_GET['date'] : "";
    $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

    $sql = "SELECT s.id, s.date, s.product_id, p.name AS product_name, s.price, s.quantity, s.earnings, 
                   s.visitors_male, s.visitors_female, s.notes, s.createdAt
            FROM shoplogs s
            JOIN products p ON s.product_id = p.product_id
            WHERE 1=1";

    $params = [];
    $types = "";

    if (!empty($date)) {
        // Use LIKE to allow filtering by year, month, or day
        $sql .= " AND s.date LIKE ?";
        $params[] = $date . "%"; // e.g., "2025%" or "2025-10%"
        $types .= "s";
    }

    if ($product_id > 0) {
        $sql .= " AND s.product_id = ?";
        $params[] = $product_id;
        $types .= "i";
    }

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $entries = [];
    while ($row = $result->fetch_assoc()) {
        // Ensure numeric values are cast properly
        $row['price'] = floatval($row['price']);
        $row['earnings'] = floatval($row['earnings']);
        $row['visitors_male'] = intval($row['visitors_male']);
        $row['visitors_female'] = intval($row['visitors_female']);
        $entries[] = $row;
    }

    $response["success"] = true;
    $response["entries"] = $entries;

} catch (Exception $e) {
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
?>
