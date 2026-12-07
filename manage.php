<?php

require_once 'auth.php';

$user = requireRole([
    "Director",
    "Administrator"
]);

header("Cache-Control: no-store, private");

$pages = [

    ["Productions",
     "Manage theater productions.",
     "manage_productions.php"],

    ["Actors",
     "Manage actor information.",
     "manage_actors.php"],

    ["Roles",
     "Manage cast assignments.",
     "manage_records.php?module=roles"],

    ["Rehearsals",
     "Manage rehearsal schedules.",
     "manage_records.php?module=rehearsals"],

    ["Performances",
     "Manage performance schedules.",
     "manage_records.php?module=performances"],

    ["Costumes",
     "Manage costume assignments.",
     "manage_records.php?module=costumes"]

];

if ($user["account_role"] === "Administrator") {

    $pages[] = [
        "Ticket Sales",
        "Manage ticket sales and revenue.",
        "manage_records.php?module=tickets"
    ];

    $pages[] = [
        "User Accounts",
        "Manage accounts and permissions.",
        "manage_users.php"
    ];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Management Center</title>

    <link rel="stylesheet" href="style.css?v=10">

</head>

<body>

<nav class="navbar">

    <div class="logo">
        Theater Production System
    </div>

    <div class="nav-links">

        <a href="dashboard.php">Dashboard</a>

        <form action="logout.php"
              method="POST"
              class="logout-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(csrfToken()) ?>">

            <button type="submit">Logout</button>

        </form>

    </div>

</nav>

<section id="dashboard">

    <div class="dashboard-header">

        <h1>Management Center</h1>

        <p>Manage theater productions and operations.</p>

        <span class="role-badge">
            <?= htmlspecialchars($user["account_role"]) ?>
        </span>

    </div>

    <div class="dashboard-grid">

        <?php foreach ($pages as $page): ?>

            <div class="dashboard-card">

                <h3><?= htmlspecialchars($page[0]) ?></h3>

                <p><?= htmlspecialchars($page[1]) ?></p>

                <a class="button"
                   href="<?= htmlspecialchars($page[2]) ?>">

                    Manage <?= htmlspecialchars($page[0]) ?>

                </a>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<footer>
    Theater Production System
</footer>

</body>
</html>