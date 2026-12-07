<!DOCTYPE html>
<html lang="en">
<head>
    <title>Signup Test</title>
</head>
<body>

    <h1>Test Account Registration</h1>

    <form action="signup.php" method="POST">

        <input type="text" name="first_name"
               value="Test" required>

        <input type="text" name="last_name"
               value="Actor" required>

        <input type="email" name="email"
               value="testactor2@example.com" required>

        <input type="password" name="password"
               value="Theater123!" required>

        <button type="submit">Register Test Account</button>

    </form>

</body>
</html>