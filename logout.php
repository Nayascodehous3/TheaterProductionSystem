<?php

session_start();

// Only accept valid logout requests
if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )
) {
    http_response_code(403);
    exit("Invalid logout request.");
}

// Clear session information
$_SESSION = [];

// Remove the session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

// Destroy the session
session_destroy();

// Return to the homepage
header("Location: index.php#loginSection");

exit();