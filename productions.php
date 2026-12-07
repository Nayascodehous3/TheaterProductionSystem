<?php

require_once 'auth.php';

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, private");

if (empty($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([
        "error" => "Authentication required."
    ]);

    exit();

}

$user = requireLogin();

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);

    echo json_encode([
        "error" => "Method not allowed."
    ]);

    exit();

}

try {

    if ($user["account_role"] === "Actor") {

        $actor_id = $user["actor_id"];

        if ($actor_id === null) {

            echo json_encode([]);
            exit();

        }

        $stmt = $conn->prepare(
            "SELECT DISTINCT p.production_id,
                    p.production_name,
                    p.description,
                    p.poster_image
             FROM Production p
             JOIN `Role` r
             ON p.production_id = r.production_id
             WHERE r.actor_id = ?
             ORDER BY p.production_name"
        );

        $stmt->bind_param("i", $actor_id);

        $stmt->execute();

        $productions = $stmt->get_result()
                            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

    } elseif (
        in_array(
            $user["account_role"],
            ["Director", "Administrator"],
            true
        )
    ) {

        $productions = $conn->query(
            "SELECT production_id,
                    production_name,
                    description,
                    poster_image
             FROM Production
             ORDER BY production_name"
        )->fetch_all(MYSQLI_ASSOC);

    } else {

        http_response_code(403);

        echo json_encode([
            "error" => "Access denied."
        ]);

        exit();

    }

    echo json_encode($productions);

} catch (mysqli_sql_exception $ex) {

    error_log($ex->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to retrieve productions."
    ]);

}