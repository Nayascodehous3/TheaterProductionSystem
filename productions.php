
<?php

header("Content-Type: application/json");

include 'db.php';

$conn->set_charset("utf8mb4");

$sql = "SELECT production_id, production_name, description, poster_image
        FROM Production
        ORDER BY production_id ASC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve productions."
    ]);

    exit;
}

$productions = [];

while ($row = $result->fetch_assoc()) {
    $productions[] = $row;
}

echo json_encode([
    "success" => true,
    "productions" => $productions
]);

$conn->close();

?>
