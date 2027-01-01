
<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:5173");

require_once __DIR__ . "/../config/db.php";

$sql = "SELECT
            id,
            name,
            city,
            location,
            price,
            gender,
            rating,
            room_type,
            description,
            image
        FROM properties
        ORDER BY id DESC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch properties."
    ]);
    exit;
}

$properties = [];

while ($row = $result->fetch_assoc()) {
    $properties[] = $row;
}

echo json_encode([
    "success" => true,
    "properties" => $properties
]);

$conn->close();
?>

