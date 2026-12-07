<?php

require_once 'auth.php';

$user = requireRole([
    "Director",
    "Administrator"
]);

header("Cache-Control: no-store, private");

function escape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Process Actor CRUD operations
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";

    $actor_id = (int) ($_POST["actor_id"] ?? 0);

    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $headshot_image = trim($_POST["headshot_image"] ?? "");

    try {

        // Validate new or updated actor information
        if ($action === "add" || $action === "edit") {

            if (
                $first_name === "" ||
                $last_name === "" ||
                $email === ""
            ) {
                throw new RuntimeException(
                    "Please complete all required fields."
                );
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                throw new RuntimeException(
                    "Please enter a valid email address."
                );

            }

            if (
                strlen($first_name) > 100 ||
                strlen($last_name) > 100 ||
                strlen($email) > 150 ||
                strlen($phone) > 25 ||
                strlen($headshot_image) > 255
            ) {
                throw new RuntimeException(
                    "One or more fields exceed the allowed length."
                );
            }

            if (
                $phone !== "" &&
                !preg_match('/^[0-9+(). -]+$/', $phone)
            ) {
                throw new RuntimeException(
                    "Please enter a valid phone number."
                );
            }

            // Validate optional image path
            if ($headshot_image !== "") {

                if (
                    !preg_match(
                        '/^images\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
                        $headshot_image
                    ) ||
                    !is_file(__DIR__ . "/" . $headshot_image)
                ) {
                    throw new RuntimeException(
                        "Please enter a valid headshot image path."
                    );
                }

            }

        }

        // CREATE
        if ($action === "add") {

            $stmt = $conn->prepare(
                "INSERT INTO Actor (
                    first_name,
                    last_name,
                    email,
                    phone,
                    headshot_image
                )
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $first_name,
                $last_name,
                $email,
                $phone,
                $headshot_image
            );

            $stmt->execute();
            $stmt->close();

            $_SESSION["actor_success"] =
                "Actor added successfully.";

        }

        // UPDATE
        elseif ($action === "edit") {

            if ($actor_id <= 0) {

                throw new RuntimeException(
                    "Invalid actor."
                );

            }

            $stmt = $conn->prepare(
                "UPDATE Actor
                 SET first_name = ?,
                     last_name = ?,
                     email = ?,
                     phone = ?,
                     headshot_image = ?
                 WHERE actor_id = ?"
            );

            $stmt->bind_param(
                "sssssi",
                $first_name,
                $last_name,
                $email,
                $phone,
                $headshot_image,
                $actor_id
            );

            $stmt->execute();
            $stmt->close();

            $_SESSION["actor_success"] =
                "Actor update submitted successfully.";

        }

        // DELETE
        elseif ($action === "delete") {

            if ($actor_id <= 0) {

                throw new RuntimeException(
                    "Invalid actor."
                );

            }

            $stmt = $conn->prepare(
                "DELETE FROM Actor
                 WHERE actor_id = ?"
            );

            $stmt->bind_param("i", $actor_id);

            $stmt->execute();

            $deleted = $stmt->affected_rows;

            $stmt->close();

            if ($deleted !== 1) {

                throw new RuntimeException(
                    "Actor was not found."
                );

            }

            $_SESSION["actor_success"] =
                "Actor deleted successfully.";

        } else {

            throw new RuntimeException(
                "Invalid operation."
            );

        }

    } catch (mysqli_sql_exception $e) {

        error_log($e->getMessage());

        if ($e->getCode() == 1062) {

            $_SESSION["actor_error"] =
                "An actor with this email already exists.";

        } elseif ($e->getCode() == 1451) {

            $_SESSION["actor_error"] =
                "Cannot delete this actor because they have assigned roles.";

        } else {

            $_SESSION["actor_error"] =
                "A database error occurred.";

        }

    } catch (RuntimeException $e) {

        $_SESSION["actor_error"] =
            $e->getMessage();

    }

    header("Location: manage_actors.php");
    exit();

}

// Retrieve feedback messages
$success = $_SESSION["actor_success"] ?? "";
$error = $_SESSION["actor_error"] ?? "";

unset(
    $_SESSION["actor_success"],
    $_SESSION["actor_error"]
);

// Retrieve actor selected for editing
$editing = null;

if (isset($_GET["edit"])) {

    $edit_id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT *
         FROM Actor
         WHERE actor_id = ?"
    );

    $stmt->bind_param("i", $edit_id);

    $stmt->execute();

    $editing = $stmt->get_result()->fetch_assoc();

    $stmt->close();

}

// READ all actors
$result = $conn->query(
    "SELECT actor_id,
            first_name,
            last_name,
            email,
            phone,
            headshot_image
     FROM Actor
     ORDER BY actor_id ASC"
);

$actors = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Actors</title>

    <link rel="stylesheet" href="style.css?v=9">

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
                       value="<?= escape(csrfToken()) ?>">

                <button type="submit">Logout</button>

            </form>

        </div>

    </nav>

    <section id="actors">

        <div class="dashboard-header">

            <h1>Manage Actors</h1>

            <p>
                Add, view, edit and delete actor records.
            </p>

        </div>

        <!-- Feedback -->

        <?php if ($success): ?>

            <div class="message success-message">

                <?= escape($success) ?>

            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="message error-message">

                <?= escape($error) ?>

            </div>

        <?php endif; ?>

        <!-- Actor Form -->

        <div class="dashboard-card">

            <h2>

                <?= $editing
                    ? "Edit Actor"
                    : "Add New Actor" ?>

            </h2>

            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape(csrfToken()) ?>">

                <input type="hidden"
                       name="action"
                       value="<?= $editing ? 'edit' : 'add' ?>">

                <input type="hidden"
                       name="actor_id"
                       value="<?= escape(
                           $editing["actor_id"] ?? ""
                       ) ?>">

                <label>First Name</label>

                <input type="text"
                       name="first_name"
                       maxlength="100"
                       value="<?= escape(
                           $editing["first_name"] ?? ""
                       ) ?>"
                       required>

                <label>Last Name</label>

                <input type="text"
                       name="last_name"
                       maxlength="100"
                       value="<?= escape(
                           $editing["last_name"] ?? ""
                       ) ?>"
                       required>

                <label>Email Address</label>

                <input type="email"
                       name="email"
                       maxlength="150"
                       value="<?= escape(
                           $editing["email"] ?? ""
                       ) ?>"
                       required>

                <label>Phone Number</label>

                <input type="tel"
                       name="phone"
                       maxlength="25"
                       value="<?= escape(
                           $editing["phone"] ?? ""
                       ) ?>">

                <label>Headshot Image Path</label>

                <input type="text"
                       name="headshot_image"
                       maxlength="255"
                       placeholder="images/actor.jpg"
                       value="<?= escape(
                           $editing["headshot_image"] ?? ""
                       ) ?>">

                <button type="submit">

                    <?= $editing
                        ? "Update Actor"
                        : "Add Actor" ?>

                </button>

                <?php if ($editing): ?>

                    <a href="manage_actors.php"
                       class="button">

                        Cancel Editing

                    </a>

                <?php endif; ?>

            </form>

        </div>

        <!-- Actor Records -->

        <h2 style="margin-top: 35px;">

            All Actors (<?= count($actors) ?>)

        </h2>

        <div id="actorList">

            <?php foreach ($actors as $actor): ?>

                <div class="production-card">

                    <?php if (
                        !empty($actor["headshot_image"])
                    ): ?>

                        <img
                            src="<?= escape(
                                $actor["headshot_image"]
                            ) ?>"
                            alt="<?= escape(
                                $actor["first_name"] . " " .
                                $actor["last_name"]
                            ) ?>"
                        >

                    <?php endif; ?>

                    <h3>

                        <?= escape(
                            $actor["first_name"] . " " .
                            $actor["last_name"]
                        ) ?>

                    </h3>

                    <p>
                        <strong>Actor ID:</strong>
                        <?= (int) $actor["actor_id"] ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?= escape($actor["email"]) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?= escape(
                            $actor["phone"] ?: "Not provided"
                        ) ?>
                    </p>

                    <a class="button"
                       href="?edit=<?= (int)
                           $actor["actor_id"] ?>">

                        Edit

                    </a>

                    <form method="POST"
                          onsubmit="return confirm(
                              'Are you sure you want to delete this actor?'
                          );">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape(csrfToken()) ?>">

                        <input type="hidden"
                               name="action"
                               value="delete">

                        <input type="hidden"
                               name="actor_id"
                               value="<?= (int)
                                   $actor["actor_id"] ?>">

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