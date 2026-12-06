
<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT user_id, first_name, last_name,
                   email, password_hash, account_role
            FROM UserAccount
            WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $stmt->bind_result(
        $user_id,
        $first_name,
        $last_name,
        $stored_email,
        $password_hash,
        $account_role
    );

    if ($stmt->fetch() && password_verify($password, $password_hash)) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user_id;
        $_SESSION["first_name"] = $first_name;
        $_SESSION["last_name"] = $last_name;
        $_SESSION["email"] = $stored_email;
        $_SESSION["account_role"] = $account_role;

        $message = "Login successful! Welcome " .
                   htmlspecialchars($first_name) . ".";

    } else {

        $message = "Incorrect email or password.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login to Your Account</h1>

<p><?php echo $message; ?></p>

<form method="POST" action="login.php">

    <input type="email" name="email"
           placeholder="Email" required>

    <br><br>

    <input type="password" name="password"
           placeholder="Password" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<a href="signup.php">Don't have an account? Sign Up</a>

</body>
</html>
