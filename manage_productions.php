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

// Process database operations
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";

    $production_id = (int) (
        $_POST["production_id"] ?? 0
    );

    $name = trim($_POST["production_name"] ?? "");

    $description = trim($_POST["description"] ?? "");

    $poster_image = trim($_POST["poster_image"] ?? "");

    try {

        if ($action === "add" || $action === "edit") {

            if (
                $name === "" ||
                $description === "" ||
                strlen($name) > 150 ||
                strlen($poster_image) > 255
            ) {
                throw new RuntimeException(
                    "Please enter valid production information."
                );
            }

            // Validate optional image path
            if ($poster_image !== "") {

                if (
                    !preg_match(
                        '/^images\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i',
                        $poster_image
                    ) ||
                    !is_file(__DIR__ . "/" . $poster_image)
                ) {
                    throw new RuntimeException(
                        "Please enter a valid image path from the images folder."
                    );
                }

            }

        }

        // CREATE
        if ($action === "add") {

            $stmt = $conn->prepare(
                "INSERT INTO Production (
                    production_name,
                    description,
                    poster_image
                )
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $description,
                $poster_image
            );

            $stmt->execute();
            $stmt->close();

            $_SESSION["production_success"] =
                "Production added successfully.";

        }

        // UPDATE
        elseif ($action === "edit") {

            if ($production_id <= 0) {
                throw new RuntimeException(
                    "Invalid production."
                );
            }

            $stmt = $conn->prepare(
                "UPDATE Production
                 SET production_name = ?,
                     description = ?,
                     poster_image = ?
                 WHERE production_id = ?"
            );

            $stmt->bind_param(
                "sssi",
                $name,
                $description,
                $poster_image,
                $production_id
            );

            $stmt->execute();
            $stmt->close();

            $_SESSION["production_success"] =
                "Production update submitted successfully.";

        }

        // DELETE
        elseif ($action === "delete") {

            if ($production_id <= 0) {
                throw new RuntimeException(
                    "Invalid production."
                );
            }

            $stmt = $conn->prepare(
                "DELETE FROM Production
                 WHERE production_id = ?"
            );

            $stmt->bind_param(
                "i",
                $production_id
            );

            $stmt->execute();

            $deleted = $stmt->affected_rows;

            $stmt->close();

            if ($deleted !== 1) {
                throw new RuntimeException(
                    "Production was not found."
                );
            }

            $_SESSION["production_success"] =
                "Production deleted successfully.";

        } else {

            throw new RuntimeException(
                "Invalid operation."
            );

        }

    } catch (mysqli_sql_exception $e) {

        error_log($e->getMessage());

        if ($e->getCode() == 1451) {

            $_SESSION["production_error"] =
                "Cannot delete this production because related records exist.";

        } else {

            $_SESSION["production_error"] =
                "A database error occurred. Please try again.";

        }

    } catch (RuntimeException $e) {

        $_SESSION["production_error"] =
            $e->getMessage();

    }

    header("Location: manage_productions.php");
    exit();

}

// Retrieve feedback messages
$success = $_SESSION["production_success"] ?? "";
$error = $_SESSION["production_error"] ?? "";

unset(
    $_SESSION["production_success"],
    $_SESSION["production_error"]
);

// Retrieve production selected for editing
$editing = null;

if (isset($_GET["edit"])) {

    $edit_id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT *
         FROM Production
         WHERE production_id = ?"
    );

    $stmt->bind_param("i", $edit_id);

    $stmt->execute();

    $editing = $stmt->get_result()->fetch_assoc();

    $stmt->close();

}

// READ all productions
$result = $conn->query(
    "SELECT production_id,
            production_name,
            description,
            poster_image
     FROM Production
     ORDER BY production_id ASC"
);

$productions = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Productions</title>

    <link rel="stylesheet" href="style.css?v=8">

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

    <section id="productions">

        <div class="dashboard-header">

            <h1>Manage Productions</h1>

            <p>
                Create, view, edit and delete
                theater productions.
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

        <!-- Production Form -->

        <div class="dashboard-card">

            <h2>

                <?= $editing
                    ? "Edit Production"
                    : "Add New Production" ?>

            </h2>

            <form method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape(csrfToken()) ?>">

                <input type="hidden"
                       name="action"
                       value="<?= $editing ? 'edit' : 'add' ?>">

                <input type="hidden"
                       name="production_id"
                       value="<?= escape(
                           $editing["production_id"] ?? ""
                       ) ?>">

                <label>Production Name</label>

                <input type="text"
                       name="production_name"
                       maxlength="150"
                       value="<?= escape(
                           $editing["production_name"] ?? ""
                       ) ?>"
                       required>

                <label>Description</label>

                <textarea
                    name="description"
                    required><?= escape(
                        $editing["description"] ?? ""
                    ) ?></textarea>

                <label>Poster Image Path</label>

                <input type="text"
                       name="poster_image"
                       maxlength="255"
                       placeholder="images/poster.jpg"
                       value="<?= escape(
                           $editing["poster_image"] ?? ""
                       ) ?>">

                <p>
                    Enter the path of an existing image
                    in your images folder.
                </p>

                <button type="submit">

                    <?= $editing
                        ? "Update Production"
                        : "Add Production" ?>

                </button>

                <?php if ($editing): ?>

                    <a href="manage_productions.php"
                       class="button">

                        Cancel Editing

                    </a>

                <?php endif; ?>

            </form>

        </div>

        <!-- Production Records -->

        <h2 style="margin-top: 35px;">

            All Productions (<?= count($productions) ?>)

        </h2>

        <div id="productionList">

            <?php foreach ($productions as $production): ?>

                <div class="production-card">

                    <?php if (
                        !empty($production["poster_image"])
                    ): ?>

                        <img
                            src="<?= escape(
                                $production["poster_image"]
                            ) ?>"
                            alt="<?= escape(
                                $production["production_name"]
                            ) ?>"
                        >

                    <?php endif; ?>

                    <h3>

                        <?= escape(
                            $production["production_name"]
                        ) ?>

                    </h3>

                    <p>

                        <?= escape(
                            $production["description"]
                        ) ?>

                    </p>

                    <a class="button"
                       href="?edit=<?= (int)
                           $production["production_id"] ?>">

                        Edit

                    </a>

                    <form method="POST"
                          onsubmit="return confirm(
                              'Are you sure you want to delete this production?'
                          );">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape(csrfToken()) ?>">

                        <input type="hidden"
                               name="action"
                               value="delete">

                        <input type="hidden"
                               name="production_id"
                               value="<?= (int)
                                   $production["production_id"] ?>">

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