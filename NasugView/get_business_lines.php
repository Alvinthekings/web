<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db.php"; // make sure this connects correctly to your database

$response = ["success" => false, "data" => []];

try {
    $query = "SELECT id, line FROM business_line";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $lines = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $lines[] = [
                "label" => $row["line"],
                "value" => $row["id"]
            ];
        }

        $response["success"] = true;
        $response["data"] = $lines;
    } else {
        $response["message"] = "No business lines found.";
    }
} catch (Exception $e) {
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
?>