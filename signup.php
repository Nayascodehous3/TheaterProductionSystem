<?php

require_once 'db.php';

// Redirect with registration feedback
function finish($status)
{
    header(
        "Location: index.php?signup=" .
        urlencode($status) .
        "#signupSection"
    );

    exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php#signupSection");
    exit();

}

// Retrieve registration information
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validate required fields
if (
    $first_name === "" ||
    $last_name === "" ||
    $email === "" ||
    $password === ""
) {
    finish("empty");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    finish("invalid");
}

// Validate field lengths
if (
    strlen($first_name) > 100 ||
    strlen($last_name) > 100 ||
    strlen($email) > 150
) {
    finish("invalid");
}

// Validate password length
if (strlen($password) < 8 || strlen($password) > 72) {
    finish("weak");
}

// Hash the password securely
$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// New registrations receive the Actor role
$account_role = "Actor";

try {

    // Check whether the email already exists
    $check = $conn->prepare(
        "SELECT user_id
         FROM UserAccount
         WHERE email = ?"
    );

    $check->bind_param("s", $email);

    $check->execute();

    $check->store_result();

    if ($check->num_rows > 0) {

        $check->close();

        finish("exists");

    }

    $check->close();

    // Insert the new account into MySQL
    $sql = "INSERT INTO UserAccount (
                first_name,
                last_name,
                email,
                password_hash,
                account_role
            )
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $first_name,
        $last_name,
        $email,
        $password_hash,
        $account_role
    );

    $stmt->execute();

    if ($stmt->affected_rows !== 1) {

        $stmt->close();

        finish("error");

    }

    $stmt->close();

    $conn->close();

    // Registration successful
    finish("success");

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    if ($e->getCode() == 1062) {

        finish("exists");

    }

    finish("error");

}