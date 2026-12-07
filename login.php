<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_matric"] = $user["matric"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_role"] = $user["role"];
        header("Location: users.php");
        exit;
    } else {
        $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php if ($error !== ""): ?>
        <p><?php echo $error; ?></p>
    <?php else: ?>
        <form method="POST" action="login.php">
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" required><br><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>