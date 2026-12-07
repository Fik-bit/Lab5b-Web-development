<?php
require_once "auth.php";
require_once "db.php";

$matric = $_GET["matric"] ?? $_POST["matric"] ?? "";
if ($matric === "") {
    header("Location: users.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $role = trim($_POST["role"] ?? "");

    if ($name !== "" && $role !== "") {
        $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
        $stmt->bind_param("sss", $name, $role, $matric);
        $stmt->execute();
        $stmt->close();

        header("Location: users.php");
        exit;
    }
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>

    <form method="POST" action="update.php">
        <label for="matric">Matric</label>
        <input type="text" id="matric" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly><br><br>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required><br><br>

        <label for="role">Access Level</label>
        <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>