<?php
require_once 'auth.php';

$user = requireRole(["Director", "Administrator"]);

header("Cache-Control: no-store, private");

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Configuration for each database table
$modules = [

    "roles" => [
        "title" => "Roles",
        "table" => "Role",
        "id" => "role_id",
        "fields" => [
            "production_id" => ["Production", "production"],
            "role_name" => ["Role Name", "text"],
            "description" => ["Description", "textarea"],
            "actor_id" => ["Actor", "actor"]
        ]
    ],

    "rehearsals" => [
        "title" => "Rehearsals",
        "table" => "Rehearsal",
        "id" => "rehearsal_id",
        "fields" => [
            "production_id" => ["Production", "production"],
            "rehearsal_date" => ["Rehearsal Date", "date"],
            "start_time" => ["Start Time", "time"],
            "end_time" => ["End Time", "time"],
            "location" => ["Location", "text"]
        ]
    ],

    "performances" => [
        "title" => "Performances",
        "table" => "Performance",
        "id" => "performance_id",
        "fields" => [
            "production_id" => ["Production", "production"],
            "performance_date" => ["Performance Date", "date"],
            "performance_time" => ["Performance Time", "time"],
            "location" => ["Location", "text"]
        ]
    ],

    "costumes" => [
        "title" => "Costumes",
        "table" => "Costume",
        "id" => "costume_id",
        "fields" => [
            "production_id" => ["Production", "production"],
            "role_id" => ["Assigned Role", "role"],
            "costume_name" => ["Costume Name", "text"],
            "description" => ["Description", "textarea"],
            "costume_image" => ["Image Path", "image"]
        ]
    ],

    "tickets" => [
        "title" => "Ticket Sales",
        "table" => "TicketSale",
        "id" => "ticket_sale_id",
        "fields" => [
            "performance_id" => ["Performance", "performance"],
            "ticket_price" => ["Ticket Price", "decimal"],
            "quantity_sold" => ["Quantity Sold", "number"],
            "sale_date" => ["Sale Date", "date"]
        ]
    ]

];

$module = $_GET["module"] ?? "roles";

if (!is_string($module) || !isset($modules[$module])) {
    http_response_code(404);
    exit("Invalid management module.");
}

if ($module === "tickets" &&
    $user["account_role"] !== "Administrator") {
    http_response_code(403);
    exit("Access denied.");
}

$config = $modules[$module];
$table = $config["table"];
$id = $config["id"];
$fields = $config["fields"];

$url = "manage_records.php?module=" . $module;

// Dropdown options from MySQL
$options = [];

$queries = [
    "production" =>
        "SELECT production_id AS id,
         production_name AS label
         FROM Production ORDER BY production_name",

    "actor" =>
        "SELECT actor_id AS id,
         CONCAT(first_name, ' ', last_name) AS label
         FROM Actor ORDER BY first_name",

    "role" =>
        "SELECT r.role_id AS id,
         CONCAT(p.production_name, ' - ', r.role_name) AS label
         FROM `Role` r
         JOIN Production p
         ON r.production_id = p.production_id",

    "performance" =>
        "SELECT f.performance_id AS id,
         CONCAT(p.production_name, ' - ',
         f.performance_date, ' ', f.performance_time) AS label
         FROM Performance f
         JOIN Production p
         ON f.production_id = p.production_id"
];

foreach ($queries as $type => $sql) {
    $options[$type] = $conn->query($sql)
                           ->fetch_all(MYSQLI_ASSOC);
}

// CREATE, UPDATE and DELETE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";
    $record_id = (int)($_POST["record_id"] ?? 0);

    try {

        if ($action === "delete") {

            $stmt = $conn->prepare(
                "DELETE FROM `$table` WHERE `$id` = ?"
            );

            $stmt->bind_param("i", $record_id);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new RuntimeException("Record not found.");
            }

            $stmt->close();

            $_SESSION["record_success"] =
                "Record deleted successfully.";

        } elseif ($action === "add" || $action === "edit") {

            $values = [];

            foreach ($fields as $column => $field) {

                $raw = $_POST[$column] ?? "";

                if (!is_string($raw)) {
                    throw new RuntimeException("Invalid input.");
                }

                $value = trim($raw);
                $type = $field[1];

                $optional = in_array(
                    $column,
                    ["description", "costume_image"],
                    true
                );

                if (!$optional && $value === "") {
                    throw new RuntimeException(
                        $field[0] . " is required."
                    );
                }

                if (isset($options[$type])) {

                    $valid = false;

                    foreach ($options[$type] as $option) {
                        if ((string)$option["id"] === $value) {
                            $valid = true;
                            break;
                        }
                    }

                    if (!$valid) {
                        throw new RuntimeException(
                            "Select a valid " . $field[0] . "."
                        );
                    }
                }

                if ($type === "number" &&
                    (!ctype_digit($value) ||
                     (int)$value < 1 ||
                     (int)$value > 2147483647)) {

                    throw new RuntimeException(
                        "Quantity must be a positive whole number."
                    );
                }

                if ($type === "decimal" &&
                    !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value)) {

                    throw new RuntimeException(
                        "Enter a valid non-negative ticket price."
                    );
                }

                if ($type === "date") {

                    $date = DateTime::createFromFormat(
                        "!Y-m-d", $value
                    );

                    if (!$date ||
                        $date->format("Y-m-d") !== $value) {

                        throw new RuntimeException(
                            "Enter a valid date."
                        );
                    }
                }

                if ($type === "time" &&
                    !preg_match(
                        '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/',
                        $value
                    )) {

                    throw new RuntimeException(
                        "Enter a valid time."
                    );
                }

                if ($type === "text") {

                    $limit = $column === "role_name" ? 100 : 150;

                    if (strlen($value) > $limit) {
                        throw new RuntimeException(
                            $field[0] . " is too long."
                        );
                    }
                }

                if ($type === "image" && $value !== "") {

                    if (!preg_match(
                        '/^images\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
                        $value
                    ) ||
                    !is_file(__DIR__ . "/" . $value)) {

                        throw new RuntimeException(
                            "Enter a valid image path."
                        );
                    }
                }

                $values[$column] = $value;
            }

            // Rehearsal business rule
            if ($module === "rehearsals" &&
                strtotime($values["end_time"]) <=
                strtotime($values["start_time"])) {

                throw new RuntimeException(
                    "End time must be after start time."
                );
            }

            // Costume must belong to the selected production
            if ($module === "costumes") {

                $check = $conn->prepare(
                    "SELECT role_id FROM `Role`
                     WHERE role_id = ?
                     AND production_id = ?"
                );

                $check->bind_param(
                    "ii",
                    $values["role_id"],
                    $values["production_id"]
                );

                $check->execute();

                $valid = $check->get_result()->num_rows > 0;

                $check->close();

                if (!$valid) {
                    throw new RuntimeException(
                        "The selected role does not belong
                         to this production."
                    );
                }
            }

            $columns = array_keys($values);
            $params = array_values($values);

            if ($action === "add") {

                $columnList = implode(", ", $columns);

                $placeholders = implode(
                    ", ",
                    array_fill(0, count($columns), "?")
                );

                $sql = "INSERT INTO `$table`
                        ($columnList)
                        VALUES ($placeholders)";

            } else {

                if ($record_id <= 0) {
                    throw new RuntimeException("Invalid record.");
                }

                $check = $conn->prepare(
                    "SELECT `$id` FROM `$table` WHERE `$id` = ?"
                );

                $check->bind_param("i", $record_id);
                $check->execute();

                $exists = $check->get_result()->num_rows > 0;
                $check->close();

                if (!$exists) {
                    throw new RuntimeException("Record not found.");
                }

                $assignments = [];

                foreach ($columns as $column) {
                    $assignments[] = "`$column` = ?";
                }

                $sql = "UPDATE `$table` SET " .
                    implode(", ", $assignments) .
                    " WHERE `$id` = ?";

                $params[] = $record_id;
            }

            $stmt = $conn->prepare($sql);

            $types = str_repeat("s", count($params));

            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $stmt->close();

            $_SESSION["record_success"] =
                $action === "add"
                ? "Record added successfully."
                : "Record updated successfully.";

        } else {

            throw new RuntimeException("Invalid operation.");

        }

    } catch (mysqli_sql_exception $ex) {

        error_log($ex->getMessage());

        if ($ex->getCode() == 1451) {

            $_SESSION["record_error"] =
                "Cannot change or delete this record
                 because related records exist.";

        } elseif ($ex->getCode() == 1452) {

            $_SESSION["record_error"] =
                "The selected related record is invalid.";

        } else {

            $_SESSION["record_error"] =
                "Database rejected the operation.
                 Please check your information.";

        }

    } catch (RuntimeException $ex) {

        $_SESSION["record_error"] = $ex->getMessage();

    }

    header("Location: " . $url);
    exit();
}

// Feedback
$success = $_SESSION["record_success"] ?? "";
$error = $_SESSION["record_error"] ?? "";

unset(
    $_SESSION["record_success"],
    $_SESSION["record_error"]
);

// READ
$records = $conn->query(
    "SELECT * FROM `$table` ORDER BY `$id` ASC"
)->fetch_all(MYSQLI_ASSOC);

// Selected edit record
$editing = null;

if (isset($_GET["edit"])) {

    $edit_id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM `$table` WHERE `$id` = ?"
    );

    $stmt->bind_param("i", $edit_id);
    $stmt->execute();

    $editing = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

function displayValue($value, $type, $options) {

    if (isset($options[$type])) {

        foreach ($options[$type] as $option) {

            if ((string)$option["id"] === (string)$value) {
                return $option["label"];
            }

        }

    }

    if ($type === "decimal") {
        return "$" . number_format((float)$value, 2);
    }

    return $value;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage <?= e($config["title"]) ?></title>

    <link rel="stylesheet"
          href="style.css?v=10">
</head>

<body>

<nav class="navbar">

    <div class="logo">
        Theater Production System
    </div>

    <div class="nav-links">

        <a href="dashboard.php">Dashboard</a>

        <a href="manage.php">Management</a>

        <form action="logout.php"
              method="POST"
              class="logout-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <button type="submit">Logout</button>

        </form>

    </div>

</nav>

<section class="management-section">

    <div class="dashboard-header">

        <h1>Manage <?= e($config["title"]) ?></h1>

        <p>Create, view, update and delete records.</p>

    </div>

    <?php if ($success): ?>

        <div class="message success-message">
            <?= e($success) ?>
        </div>

    <?php endif; ?>

    <?php if ($error): ?>

        <div class="message error-message">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($module === "tickets"): ?>

        <?php
        $totalTickets = 0;
        $totalRevenue = 0;

        foreach ($records as $record) {
            $totalTickets += $record["quantity_sold"];

            $totalRevenue +=
                $record["ticket_price"] *
                $record["quantity_sold"];
        }
        ?>

        <div class="ticket-summary">

            <div class="production-card">
                <h3>Total Tickets Sold</h3>
                <p id="totalTicketsSold">
                    <?= number_format($totalTickets) ?>
                </p>
            </div>

            <div class="production-card">
                <h3>Total Revenue</h3>
                <p id="totalTicketRevenue">
                    $<?= number_format($totalRevenue, 2) ?>
                </p>
            </div>

        </div>

    <?php endif; ?>

    <div class="dashboard-card">

        <h2><?= $editing ? "Edit Record" : "Add Record" ?></h2>

        <form method="POST" action="<?= e($url) ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden"
                   name="action"
                   value="<?= $editing ? 'edit' : 'add' ?>">

            <input type="hidden"
                   name="record_id"
                   value="<?= e($editing[$id] ?? "") ?>">

            <?php foreach ($fields as $column => $field): ?>

                <?php
                $type = $field[1];
                $value = $editing[$column] ?? "";

                $required = !in_array(
                    $column,
                    ["description", "costume_image"],
                    true
                );
                ?>

                <label for="<?= e($column) ?>">
                    <?= e($field[0]) ?>
                </label>

                <?php if (isset($options[$type])): ?>

                    <select name="<?= e($column) ?>"
                            id="<?= e($column) ?>"
                            required>

                        <option value="">Select an option</option>

                        <?php foreach ($options[$type] as $option): ?>

                            <option
                                value="<?= e($option["id"]) ?>"
                                <?= (string)$value ===
                                    (string)$option["id"]
                                    ? "selected" : "" ?>>

                                <?= e($option["label"]) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php elseif ($type === "textarea"): ?>

                    <textarea name="<?= e($column) ?>"
                              id="<?= e($column) ?>"
                              <?= $required ? "required" : "" ?>><?= e($value) ?></textarea>

                <?php else: ?>

                    <input
                        type="<?= e(
                            $type === "decimal" ? "number" :
                            ($type === "image" ? "text" : $type)
                        ) ?>"
                        name="<?= e($column) ?>"
                        id="<?= e($column) ?>"
                        value="<?= e($value) ?>"
                        <?= $required ? "required" : "" ?>
                        <?= $type === "decimal"
                            ? 'step="0.01" min="0"' : "" ?>
                        <?= $type === "number"
                            ? 'step="1" min="1"' : "" ?>
                        <?= $type === "image"
                            ? 'placeholder="images/costume.jpg"' : "" ?>
                    >

                <?php endif; ?>

            <?php endforeach; ?>

            <button type="submit">

                <?= $editing ? "Update Record" : "Add Record" ?>

            </button>

            <?php if ($editing): ?>

                <a class="button" href="<?= e($url) ?>">
                    Cancel Editing
                </a>

            <?php endif; ?>

        </form>

    </div>

    <h2 style="margin-top: 35px;">

        All <?= e($config["title"]) ?>
        (<?= count($records) ?>)

    </h2>

    <div class="dashboard-grid">

        <?php foreach ($records as $record): ?>

            <div class="production-card">

                <h3>Record #<?= (int)$record[$id] ?></h3>

                <?php foreach ($fields as $column => $field): ?>

                    <?php if (
                        $field[1] === "image" &&
                        !empty($record[$column])
                    ): ?>

                        <img src="<?= e($record[$column]) ?>"
                             alt="Costume image">

                    <?php else: ?>

                        <p>
                            <strong><?= e($field[0]) ?>:</strong>

                            <?= e(displayValue(
                                $record[$column],
                                $field[1],
                                $options
                            )) ?>
                        </p>

                    <?php endif; ?>

                <?php endforeach; ?>

                <a class="button"
                   href="<?= e($url) ?>&amp;edit=<?= (int)$record[$id] ?>">
                    Edit
                </a>

                <form method="POST"
                      action="<?= e($url) ?>"
                      onsubmit="return confirm('Delete this record?');">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e(csrfToken()) ?>">

                    <input type="hidden"
                           name="action"
                           value="delete">

                    <input type="hidden"
                           name="record_id"
                           value="<?= (int)$record[$id] ?>">

                    <button type="submit"
                            class="delete-button">
                        Delete
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<footer>
    Theater Production System
</footer>

</body>
</html>