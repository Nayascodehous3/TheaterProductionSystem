<?php

require_once "db.php";

echo "Database connected successfully!<br>";

$stmt = $pdo->query("SELECT COUNT(*) FROM Production");

echo "Total productions: " . $stmt->fetchColumn();