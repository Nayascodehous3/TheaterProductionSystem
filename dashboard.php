<?php

require_once 'auth.php';

$user = requireLogin();

header("Cache-Control: no-store, private");

function escape($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$first_name = $user["first_name"];
$last_name = $user["last_name"];
$email = $user["email"];
$account_role = $user["account_role"];
$actor_id = $user["actor_id"];

$productions = [];
$roles = [];
$rehearsals = [];
$performances = [];
$costumes = [];

// Retrieve records belonging to the logged-in actor
function actorRecords($sql, $actor_id)
{
    global $conn;

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $actor_id);
    $stmt->execute();

    $records = $stmt->get_result()
                    ->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $records;
}

// ACTOR DASHBOARD
if ($account_role === "Actor") {

    if ($actor_id !== null) {

        // Assigned productions
        $productions = actorRecords(
            "SELECT DISTINCT p.production_id,
                    p.production_name,
                    p.description,
                    p.poster_image
             FROM Production p
             JOIN `Role` r
             ON p.production_id = r.production_id
             WHERE r.actor_id = ?
             ORDER BY p.production_name",
            $actor_id
        );

        // Assigned roles
        $roles = actorRecords(
            "SELECT r.role_name,
                    r.description,
                    p.production_name
             FROM `Role` r
             JOIN Production p
             ON r.production_id = p.production_id
             WHERE r.actor_id = ?
             ORDER BY p.production_name",
            $actor_id
        );

        // Assigned rehearsals
        $rehearsals = actorRecords(
            "SELECT DISTINCT h.rehearsal_id,
                    p.production_name,
                    h.rehearsal_date,
                    h.start_time,
                    h.end_time,
                    h.location
             FROM Rehearsal h
             JOIN Production p
             ON h.production_id = p.production_id
             JOIN `Role` r
             ON p.production_id = r.production_id
             WHERE r.actor_id = ?
             ORDER BY h.rehearsal_date, h.start_time",
            $actor_id
        );

        // Assigned performances
        $performances = actorRecords(
            "SELECT DISTINCT f.performance_id,
                    p.production_name,
                    f.performance_date,
                    f.performance_time,
                    f.location
             FROM Performance f
             JOIN Production p
             ON f.production_id = p.production_id
             JOIN `Role` r
             ON p.production_id = r.production_id
             WHERE r.actor_id = ?
             ORDER BY f.performance_date,
                      f.performance_time",
            $actor_id
        );

        // Assigned costumes
        $costumes = actorRecords(
            "SELECT c.costume_name,
                    c.description,
                    c.costume_image,
                    p.production_name,
                    r.role_name
             FROM Costume c
             JOIN `Role` r
             ON c.role_id = r.role_id
             AND c.production_id = r.production_id
             JOIN Production p
             ON c.production_id = p.production_id
             WHERE r.actor_id = ?",
            $actor_id
        );

    }

// DIRECTOR AND ADMINISTRATOR DASHBOARD
} elseif (
    in_array(
        $account_role,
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
    exit("Access denied.");

}

// Dashboard statistics
$statistics = [];

if ($account_role === "Actor") {

    $statistics = [
        ["Assigned Productions", count($productions)],
        ["Assigned Roles", count($roles)],
        ["Rehearsals", count($rehearsals)],
        ["Performances", count($performances)],
        ["Costumes", count($costumes)]
    ];

} else {

    $statistics = [
        ["Total Productions", count($productions)]
    ];

    $tables = [
        "Total Actors" => "Actor",
        "Assigned Roles" => "Role",
        "Rehearsals" => "Rehearsal",
        "Performances" => "Performance",
        "Costumes" => "Costume"
    ];

    if ($account_role === "Administrator") {

        $tables["Ticket Sale Records"] = "TicketSale";
        $tables["User Accounts"] = "UserAccount";

    }

    foreach ($tables as $label => $table) {

        $result = $conn->query(
            "SELECT COUNT(*) AS total FROM `$table`"
        );

        $statistics[] = [
            $label,
            $result->fetch_assoc()["total"]
        ];

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Theater Production System</title>

    <link rel="stylesheet" href="style.css?v=12">

</head>

<body>

<nav class="navbar">

    <div class="logo">
        Theater Production System
    </div>

    <div class="nav-links">

        <a href="dashboard.php">Dashboard</a>

        <a href="#productionList">Productions</a>

        <?php if ($account_role === "Actor"): ?>

            <a href="#assignedRoles">My Roles</a>

            <a href="#assignedRehearsals">Rehearsals</a>

            <a href="#assignedPerformances">Performances</a>

            <a href="#assignedCostumes">Costumes</a>

        <?php else: ?>

            <a href="manage.php">Management</a>

        <?php endif; ?>

        <a href="#accountInformation">My Account</a>

        <form action="logout.php"
              method="POST"
              class="logout-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <button type="submit">Logout</button>

        </form>

    </div>

</nav>

<section id="dashboard">

    <div class="dashboard-header">

        <h1>
            Welcome, <?= escape($first_name) ?>!
        </h1>

        <p>
            Welcome to your Theater Production System dashboard.
        </p>

        <span class="role-badge">
            <?= escape($account_role) ?>
        </span>

    </div>

    <!-- Dashboard Statistics -->

    <div class="dashboard-grid">

        <?php foreach ($statistics as $stat): ?>

            <div class="dashboard-card">

                <h3><?= escape($stat[0]) ?></h3>

                <p><?= escape($stat[1]) ?></p>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if (
        $account_role === "Actor" &&
        $actor_id === null
    ): ?>

        <div class="message info-message">

            Your account has not been linked to an actor
            record yet. Please contact an administrator.

        </div>

    <?php endif; ?>

    <?php if ($account_role !== "Actor"): ?>

        <div class="dashboard-card"
             style="margin-top: 25px;">

            <h2>Management Center</h2>

            <p>
                Manage theater productions, cast members,
                schedules and other operations.
            </p>

            <a href="manage.php" class="button">

                Open Management Center

            </a>

        </div>

    <?php endif; ?>

    <!-- Productions -->

    <h2 style="margin-top: 35px;">

        <?= $account_role === "Actor"
            ? "My Assigned Productions"
            : "All Productions" ?>

    </h2>

    <div id="productionList">

        <?php if (empty($productions)): ?>

            <p class="empty-state">
                No productions available.
            </p>

        <?php endif; ?>

        <?php foreach ($productions as $production): ?>

            <div class="production-card">

                <?php if (!empty($production["poster_image"])): ?>

                    <img
                        src="<?= escape($production["poster_image"]) ?>"
                        alt="<?= escape($production["production_name"]) ?>"
                    >

                <?php endif; ?>

                <h3>
                    <?= escape($production["production_name"]) ?>
                </h3>

                <p>
                    <?= escape($production["description"]) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if ($account_role === "Actor"): ?>

        <!-- Assigned Roles -->

        <h2 id="assignedRoles" style="margin-top: 35px;">

            My Assigned Roles

        </h2>

        <div class="dashboard-grid">

            <?php if (empty($roles)): ?>

                <p class="empty-state">
                    No assigned roles.
                </p>

            <?php endif; ?>

            <?php foreach ($roles as $role): ?>

                <div class="production-card">

                    <h3><?= escape($role["role_name"]) ?></h3>

                    <p>
                        <strong>Production:</strong>
                        <?= escape($role["production_name"]) ?>
                    </p>

                    <p><?= escape($role["description"]) ?></p>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Rehearsal Schedule -->

        <h2 id="assignedRehearsals"
            style="margin-top: 35px;">

            My Rehearsal Schedule

        </h2>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Production</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Location</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($rehearsals)): ?>

                        <tr>
                            <td colspan="5">
                                No scheduled rehearsals.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($rehearsals as $rehearsal): ?>

                        <tr>

                            <td>
                                <?= escape($rehearsal["production_name"]) ?>
                            </td>

                            <td>
                                <?= escape($rehearsal["rehearsal_date"]) ?>
                            </td>

                            <td>
                                <?= escape($rehearsal["start_time"]) ?>
                            </td>

                            <td>
                                <?= escape($rehearsal["end_time"]) ?>
                            </td>

                            <td>
                                <?= escape($rehearsal["location"]) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Performance Schedule -->

        <h2 id="assignedPerformances"
            style="margin-top: 35px;">

            My Performance Schedule

        </h2>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Production</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($performances)): ?>

                        <tr>
                            <td colspan="4">
                                No scheduled performances.
                            </td>
                        </tr>

                    <?php endif; ?>

                    <?php foreach ($performances as $performance): ?>

                        <tr>

                            <td>
                                <?= escape($performance["production_name"]) ?>
                            </td>

                            <td>
                                <?= escape($performance["performance_date"]) ?>
                            </td>

                            <td>
                                <?= escape($performance["performance_time"]) ?>
                            </td>

                            <td>
                                <?= escape($performance["location"]) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Assigned Costumes -->

        <h2 id="assignedCostumes"
            style="margin-top: 35px;">

            My Assigned Costumes

        </h2>

        <div class="dashboard-grid">

            <?php if (empty($costumes)): ?>

                <p class="empty-state">
                    No assigned costumes.
                </p>

            <?php endif; ?>

            <?php foreach ($costumes as $costume): ?>

                <div class="production-card">

                    <?php if (!empty($costume["costume_image"])): ?>

                        <img
                            src="<?= escape($costume["costume_image"]) ?>"
                            alt="<?= escape($costume["costume_name"]) ?>"
                        >

                    <?php endif; ?>

                    <h3>
                        <?= escape($costume["costume_name"]) ?>
                    </h3>

                    <p>
                        <strong>Production:</strong>
                        <?= escape($costume["production_name"]) ?>
                    </p>

                    <p>
                        <strong>Role:</strong>
                        <?= escape($costume["role_name"]) ?>
                    </p>

                    <p>
                        <?= escape($costume["description"]) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- Account Information -->

    <h2 id="accountInformation"
        style="margin-top: 35px;">

        My Account

    </h2>

    <div class="dashboard-card">

        <p>
            <strong>Name:</strong>
            <?= escape($first_name . " " . $last_name) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= escape($email) ?>
        </p>

        <p>
            <strong>Account Role:</strong>
            <?= escape($account_role) ?>
        </p>

        <p>
            <strong>Status:</strong> Active
        </p>

    </div>

</section>

<footer>

    Theater Production System

</footer>

</body>
</html>