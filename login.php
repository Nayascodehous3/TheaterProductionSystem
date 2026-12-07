<?php

session_start();

require_once 'db.php';

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php#loginSection");
    exit();
}

// Retrieve submitted information
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validate required fields
if ($email === "" || $password === "") {
    header("Location: index.php?login=empty#loginSection");
    exit();
}

// Validate email address
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?login=invalid#loginSection");
    exit();
}

try {

    // Retrieve the account from MySQL
    $sql = "SELECT user_id, actor_id, first_name,
                   last_name, email, password_hash,
                   account_role
            FROM UserAccount
            WHERE email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $stmt->bind_result(
        $user_id,
        $actor_id,
        $first_name,
        $last_name,
        $stored_email,
        $password_hash,
        $account_role
    );

    // Verify account credentials
    if ($stmt->fetch() &&
        password_verify($password, $password_hash)) {

        // Prevent session fixation
        session_regenerate_id(true);

        // Store authenticated user information
        $_SESSION["user_id"] = $user_id;
        $_SESSION["actor_id"] = $actor_id;
        $_SESSION["first_name"] = $first_name;
        $_SESSION["last_name"] = $last_name;
        $_SESSION["email"] = $stored_email;
        $_SESSION["account_role"] = $account_role;
        $_SESSION["logged_in"] = true;

        $stmt->close();
        $conn->close();

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();

    } else {

        $stmt->close();
        $conn->close();

        header("Location: index.php?login=incorrect#loginSection");
        exit();

    }

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    header("Location: index.php?login=error#loginSection");
    exit();

}