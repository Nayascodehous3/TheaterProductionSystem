<?php

require_once 'auth.php';

$user = requireRole(["Administrator"]);

header("Cache-Control: no-store, private");

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$roles = ["Actor", "Director", "Administrator"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["user_id"] ?? 0);

    try {

        if ($action === "delete") {

            if ($id === (int)$user["user_id"]) {
                throw new RuntimeException(
                    "You cannot delete your own account."
                );
            }

            $stmt = $conn->prepare(
                "DELETE FROM UserAccount WHERE user_id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new RuntimeException("Account not found.");
            }

            $stmt->close();

            $_SESSION["user_success"] =
                "Account deleted successfully.";

        } elseif ($action === "add" || $action === "edit") {

            $first = trim($_POST["first_name"] ?? "");
            $last = trim($_POST["last_name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $role = $_POST["account_role"] ?? "";
            $password = $_POST["password"] ?? "";

            $actor_id = empty($_POST["actor_id"])
                ? null
                : (int)$_POST["actor_id"];

            if (
                $first === "" ||
                $last === "" ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($first) > 100 ||
                strlen($last) > 100 ||
                strlen($email) > 150
            ) {
                throw new RuntimeException(
                    "Enter valid account information."
                );
            }

            if (!in_array($role, $roles, true)) {
                throw new RuntimeException("Invalid account role.");
            }

            if (
                $action === "edit" &&
                $id === (int)$user["user_id"] &&
                $role !== "Administrator"
            ) {
                throw new RuntimeException(
                    "You cannot remove your own administrator permissions."
                );
            }

            if ($role !== "Actor") {
                $actor_id = null;
            }

            if ($actor_id !== null) {

                $check = $conn->prepare(
                    "SELECT actor_id FROM Actor
                     WHERE actor_id = ?"
                );

                $check->bind_param("i", $actor_id);
                $check->execute();

                $exists = $check->get_result()->num_rows > 0;
                $check->close();

                if (!$exists) {
                    throw new RuntimeException("Invalid actor.");
                }

                $check = $conn->prepare(
                    "SELECT user_id FROM UserAccount
                     WHERE actor_id = ?
                     AND user_id != ?"
                );

                $check->bind_param("ii", $actor_id, $id);
                $check->execute();

                $assigned = $check->get_result()->num_rows > 0;
                $check->close();

                if ($assigned) {
                    throw new RuntimeException(
                        "This actor is already linked to another account."
                    );
                }
            }

            if ($action === "add" || $password !== "") {

                if (
                    strlen($password) < 8 ||
                    strlen($password) > 72
                ) {
                    throw new RuntimeException(
                        "Password must contain 8 to 72 bytes."
                    );
                }

                $hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
            }

            if ($action === "edit") {

                $check = $conn->prepare(
                    "SELECT user_id FROM UserAccount
                     WHERE user_id = ?"
                );

                $check->bind_param("i", $id);
                $check->execute();

                $exists = $check->get_result()->num_rows > 0;
                $check->close();

                if (!$exists) {
                    throw new RuntimeException("Account not found.");
                }
            }

            // CREATE ACCOUNT
            if ($action === "add") {

                $stmt = $conn->prepare(
                    "INSERT INTO UserAccount (
                        actor_id,
                        first_name,
                        last_name,
                        email,
                        password_hash,
                        account_role
                    )
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "isssss",
                    $actor_id,
                    $first,
                    $last,
                    $email,
                    $hash,
                    $role
                );

            // UPDATE ACCOUNT AND PASSWORD
            } elseif ($password !== "") {

                $stmt = $conn->prepare(
                    "UPDATE UserAccount
                     SET actor_id = ?,
                         first_name = ?,
                         last_name = ?,
                         email = ?,
                         password_hash = ?,
                         account_role = ?
                     WHERE user_id = ?"
                );

                $stmt->bind_param(
                    "isssssi",
                    $actor_id,
                    $first,
                    $last,
                    $email,
                    $hash,
                    $role,
                    $id
                );

            // UPDATE WITHOUT CHANGING PASSWORD
            } else {

                $stmt = $conn->prepare(
                    "UPDATE UserAccount
                     SET actor_id = ?,
                         first_name = ?,
                         last_name = ?,
                         email = ?,
                         account_role = ?
                     WHERE user_id = ?"
                );

                $stmt->bind_param(
                    "issssi",
                    $actor_id,
                    $first,
                    $last,
                    $email,
                    $role,
                    $id
                );
            }

            $stmt->execute();
            $stmt->close();

            $_SESSION["user_success"] =
                "Account saved successfully.";

        } else {

            throw new RuntimeException("Invalid operation.");

        }

    } catch (mysqli_sql_exception $ex) {

        error_log($ex->getMessage());

        $_SESSION["user_error"] =
            $ex->getCode() == 1062
            ? "This email address is already registered."
            : "Unable to save account information.";

    } catch (RuntimeException $ex) {

        $_SESSION["user_error"] = $ex->getMessage();

    }

    header("Location: manage_users.php");
    exit();
}

$success = $_SESSION["user_success"] ?? "";
$error = $_SESSION["user_error"] ?? "";

unset(
    $_SESSION["user_success"],
    $_SESSION["user_error"]
);

// Retrieve accounts without exposing password hashes
$accounts = $conn->query(
    "SELECT u.user_id,
            u.actor_id,
            u.first_name,
            u.last_name,
            u.email,
            u.account_role,
            u.created_at,
            CONCAT(a.first_name, ' ', a.last_name) AS actor_name
     FROM UserAccount u
     LEFT JOIN Actor a ON u.actor_id = a.actor_id
     ORDER BY u.user_id"
)->fetch_all(MYSQLI_ASSOC);

$actors = $conn->query(
    "SELECT actor_id, first_name, last_name
     FROM Actor
     ORDER BY first_name"
)->fetch_all(MYSQLI_ASSOC);

$editing = null;

if (isset($_GET["edit"])) {

    foreach ($accounts as $account) {

        if (
            (int)$account["user_id"] ===
            (int)$_GET["edit"]
        ) {
            $editing = $account;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage User Accounts</title>

    <link rel="stylesheet" href="style.css?v=11">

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

        <h1>Manage User Accounts</h1>

        <p>Manage accounts, permissions and actor assignments.</p>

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

    <div class="dashboard-card">

        <h2>
            <?= $editing ? "Edit Account" : "Create Account" ?>
        </h2>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden"
                   name="action"
                   value="<?= $editing ? 'edit' : 'add' ?>">

            <input type="hidden"
                   name="user_id"
                   value="<?= e($editing["user_id"] ?? "") ?>">

            <label>First Name</label>

            <input type="text"
                   name="first_name"
                   maxlength="100"
                   value="<?= e($editing["first_name"] ?? "") ?>"
                   required>

            <label>Last Name</label>

            <input type="text"
                   name="last_name"
                   maxlength="100"
                   value="<?= e($editing["last_name"] ?? "") ?>"
                   required>

            <label>Email</label>

            <input type="email"
                   name="email"
                   maxlength="150"
                   value="<?= e($editing["email"] ?? "") ?>"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   minlength="8"
                   maxlength="72"
                   autocomplete="new-password"
                   placeholder="<?= $editing
                       ? 'Leave blank to keep current password'
                       : 'Enter password' ?>"
                   <?= $editing ? "" : "required" ?>>

            <label>Account Role</label>

            <select name="account_role" required>

                <?php foreach ($roles as $role): ?>

                    <option value="<?= e($role) ?>"
                        <?= ($editing["account_role"] ?? "Actor")
                            === $role ? "selected" : "" ?>>

                        <?= e($role) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Linked Actor (Actor accounts only)</label>

            <select name="actor_id">

                <option value="">No actor assigned</option>

                <?php foreach ($actors as $actor): ?>

                    <option
                        value="<?= (int)$actor["actor_id"] ?>"
                        <?= (string)($editing["actor_id"] ?? "")
                            === (string)$actor["actor_id"]
                            ? "selected" : "" ?>>

                        <?= e(
                            $actor["first_name"] . " " .
                            $actor["last_name"]
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">

                <?= $editing ? "Update Account" : "Create Account" ?>

            </button>

            <?php if ($editing): ?>

                <a href="manage_users.php" class="button">
                    Cancel Editing
                </a>

            <?php endif; ?>

        </form>

    </div>

    <h2 style="margin-top: 35px;">
        All User Accounts (<?= count($accounts) ?>)
    </h2>

    <div class="dashboard-grid">

        <?php foreach ($accounts as $account): ?>

            <div class="production-card">

                <h3>
                    <?= e(
                        $account["first_name"] . " " .
                        $account["last_name"]
                    ) ?>
                </h3>

                <p><?= e($account["email"]) ?></p>

                <p>
                    <strong>Role:</strong>
                    <?= e($account["account_role"]) ?>
                </p>

                <p>
                    <strong>Linked Actor:</strong>
                    <?= e($account["actor_name"] ?? "None") ?>
                </p>

                <p>
                    <strong>Created:</strong>
                    <?= e($account["created_at"]) ?>
                </p>

                <a class="button"
                   href="?edit=<?= (int)$account["user_id"] ?>">
                    Edit
                </a>

                <?php if (
                    (int)$account["user_id"] !==
                    (int)$user["user_id"]
                ): ?>

                    <form method="POST"
                          onsubmit="return confirm('Delete this account?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e(csrfToken()) ?>">

                        <input type="hidden"
                               name="action"
                               value="delete">

                        <input type="hidden"
                               name="user_id"
                               value="<?= (int)$account["user_id"] ?>">

                        <button type="submit"
                                class="delete-button">
                            Delete
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<footer>
    Theater Production System
</footer>

</body>
</html>