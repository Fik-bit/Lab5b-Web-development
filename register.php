<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $rawPassword = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    if ($matric === "" || $name === "" || $rawPassword === "" || $role === "") {
        $message = "Please fill in all fields and select a role.";
    } else {
        $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

        if ($stmt->execute()) {
            $message = "Registration successful! <a href='login.php'>Login here</a>.";
        } else {
            $message = "Error: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
</head>
<body>
    <h2>Register</h2>
    <?php if ($message !== ""): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" required><br><br>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select><br><br>

        <button type="submit">Submit</button>
    </form>

    <p>Already registered? <a href="login.php">Login here</a>.</p>
</body>
</html>