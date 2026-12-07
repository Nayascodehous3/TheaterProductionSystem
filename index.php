<?php

session_start();

if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'db.php';

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Retrieve homepage image from MySQL
$result = $conn->query(
    "SELECT poster_image
     FROM Production
     WHERE poster_image IS NOT NULL
     AND poster_image != ''
     ORDER BY production_id
     LIMIT 1"
);

$production = $result->fetch_assoc();

$heroImage = $production["poster_image"] ?? "";

if (!preg_match(
    '/^images\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
    $heroImage
)) {
    $heroImage = "";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>StageSync | Theater Production Management</title>
    <link rel="stylesheet" href="style.css?v=13">

</head>

<body>

<nav class="navbar">

    <div class="logo">
        StageSync
    </div>

    <div class="nav-links">

        <a href="#home">Home</a>

        <a href="#about">About</a>

        <button type="button" onclick="showLogin()">
            Login
        </button>

        <button type="button" onclick="showSignup()">
            Sign Up
        </button>

    </div>

</nav>

<section id="home"
         class="hero"
         <?php if ($heroImage !== ""): ?>
         style="--hero-image: url('<?= e($heroImage) ?>');"
         <?php endif; ?>>

    <div class="hero-content">

        <h1>StageSync</h1>

        <h2>Every production. Perfectly coordinated.</h2>

<p>
    Simplify theater management with one powerful platform
    for productions, actors, rehearsals, performances,
    costumes, and ticket sales.
</p>
        <button type="button" onclick="showLogin()">

            Get Started

        </button>

    </div>

</section>

<section id="loginSection" hidden>

    <h2>Login</h2>

    <div id="loginMessage" class="message" hidden></div>

    <form id="loginForm"
          action="login.php"
          method="POST">

        <label for="loginEmail">
            Email Address
        </label>

        <input type="email"
               id="loginEmail"
               name="email"
               maxlength="150"
               autocomplete="email"
               required>

        <label for="loginPassword">
            Password
        </label>

        <input type="password"
               id="loginPassword"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit">
            Login
        </button>

        <p>

            Don't have an account?

            <a href="#signupSection"
               onclick="showSignup(); return false;">

                Sign Up

            </a>

        </p>

    </form>

</section>

<section id="signupSection" hidden>

    <h2>Create Account</h2>

    <div id="signupMessage" class="message" hidden></div>

    <form id="signupForm"
          action="signup.php"
          method="POST">

        <label for="signupFirstName">
            First Name
        </label>

        <input type="text"
               id="signupFirstName"
               name="first_name"
               maxlength="100"
               required>

        <label for="signupLastName">
            Last Name
        </label>

        <input type="text"
               id="signupLastName"
               name="last_name"
               maxlength="100"
               required>

        <label for="signupEmail">
            Email Address
        </label>

        <input type="email"
               id="signupEmail"
               name="email"
               maxlength="150"
               autocomplete="email"
               required>

        <label for="signupPassword">
            Password
        </label>

        <input type="password"
               id="signupPassword"
               name="password"
               minlength="8"
               maxlength="72"
               autocomplete="new-password"
               required>

        <p>Password must contain at least 8 characters.</p>

        <button type="submit">
            Create Account
        </button>

        <p>

            Already have an account?

            <a href="#loginSection"
               onclick="showLogin(); return false;">

                Login

            </a>

        </p>

    </form>

</section>

<section id="about">

    <h2>About Our System</h2>

    <p>

        The StageSync provides a
        centralized platform for organizing theater
        productions, managing cast assignments,
        scheduling rehearsals and performances,
        tracking costumes and recording ticket sales.

    </p>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <h3>Actors</h3>

            <p>
                View assigned productions, characters,
                rehearsal schedules and costumes.
            </p>

        </div>

        <div class="dashboard-card">

            <h3>Directors</h3>

            <p>
                Manage productions, actors, roles,
                schedules and costumes.
            </p>

        </div>

        <div class="dashboard-card">

            <h3>Administrators</h3>

            <p>
                Manage user accounts, production records
                and ticket sales.
            </p>

        </div>

    </div>

</section>

<footer>

    <p>&copy; 2026 StageSync. All rights reserved.</p>
    <p>Developed by Anaya Efferson &amp; Phillip Massey</p>
    <p>Morgan State University | COSC 459</p>
</footer>

<script src="script.js?v=13"></script>

</body>

</html>