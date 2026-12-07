<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// Require an authenticated user
function requireLogin()
{
    global $conn;

    if (empty($_SESSION["user_id"])) {

        header("Location: index.php#loginSection");
        exit();

    }

    $user_id = (int) $_SESSION["user_id"];

    $stmt = $conn->prepare(
        "SELECT user_id,
                actor_id,
                first_name,
                last_name,
                email,
                account_role
         FROM UserAccount
         WHERE user_id = ?"
    );

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$user) {

        $_SESSION = [];
        session_destroy();

        header("Location: index.php#loginSection");
        exit();

    }

    // Refresh session information from MySQL
    $_SESSION["actor_id"] = $user["actor_id"];
    $_SESSION["first_name"] = $user["first_name"];
    $_SESSION["last_name"] = $user["last_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["account_role"] = $user["account_role"];

    return $user;
}

// Require specific account roles
function requireRole(array $allowedRoles)
{
    $user = requireLogin();

    if (!in_array(
        $user["account_role"],
        $allowedRoles,
        true
    )) {

        http_response_code(403);

        exit("Access denied. You do not have permission.");

    }

    return $user;
}

// Check permissions for navigation and buttons
function canManageProductions()
{
    return in_array(
        $_SESSION["account_role"] ?? "",
        ["Director", "Administrator"],
        true
    );
}

function canManageAccounts()
{
    return (
        $_SESSION["account_role"] ?? ""
    ) === "Administrator";
}

function canManageTickets()
{
    return (
        $_SESSION["account_role"] ?? ""
    ) === "Administrator";
}

// Generate security token for database forms
function csrfToken()
{
    if (empty($_SESSION["csrf_token"])) {

        $_SESSION["csrf_token"] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION["csrf_token"];
}

// Validate security token
function verifyCsrfToken()
{
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {

        http_response_code(403);

        exit("Invalid security token.");

    }
}