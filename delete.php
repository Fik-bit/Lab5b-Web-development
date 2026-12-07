<?php
require_once "auth.php";
require_once "db.php";

$matric = $_GET["matric"] ?? "";

if ($matric !== "") {
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();
}

header("Location: users.php");
exit;