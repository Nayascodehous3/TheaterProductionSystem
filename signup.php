<?php

// ------------------------------------------------------------
// signup.php  (complete file; replace your entire signup.php)
// Set DEBUG to true to see the real error on screen while testing.
// Set it back to false when everything works.
// ------------------------------------------------------------
const DEBUG = true;

if (DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

// Make mysqli throw exceptions so errors can be caught
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

include 'db.php';

// Redirect back to the homepage with a status, or show it in debug mode
function finish($status, $detail = "")
{
    global $conn;

    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }

    if (DEBUG && $status !== "success") {
        die("<pre>Signup status: $status\n$detail</pre>");
    }

    header("Location: index.html?signup=" . $status . "#signupSection");
    exit();
}

// Only accept form submissions (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    if (DEBUG) {
        die("Form was not submitted via POST. Check the form's action and method, and open the site through MAMP (http://localhost:8888), not as a file.");
    }
    header("Location: index.html");
    exit();
}

// Read and clean the form values
$first_name = trim($_POST["first_name"] ?? "");
$last_name  = trim($_POST["last_name"] ?? "");
$email      = trim($_POST["email"] ?? "");
$password   = $_POST["password"] ?? "";

// Validate
if ($first_name === "" || $last_name === "" || $email === "" || $password === "") {
    finish("empty");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    finish("invalid");
}

// Hash the password (never store plain text)
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert into the existing UserAccount table
try {

    $sql = "INSERT INTO UserAccount (first_name, last_name, email, password_hash)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $first_name, $last_name, $email, $password_hash);
    $stmt->execute();

    if ($stmt->affected_rows < 1) {
        $stmt->close();
        finish("error", "Insert ran but no rows were added.");
    }

    $stmt->close();
    finish("success");

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    // 1062 = duplicate entry (email already registered)
    $status = ($e->getCode() == 1062) ? "exists" : "error";

    finish($status, "MySQL error " . $e->getCode() . ": " . $e->getMessage());

}