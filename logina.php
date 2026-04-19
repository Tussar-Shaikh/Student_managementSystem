<?php
session_start();

$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password FROM students WHERE name = ?");
$stmt->bind_param("s", $name);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        // Password correct - set session and redirect
        $_SESSION['student_id'] = $id;
        $_SESSION['student_name'] = $name;
        header("Location: view.php");
        exit();
    } else {
        $error = "Incorrect password.";
    }
} else {
    $error = "User not found.";
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login Error</title>
    <link rel="stylesheet" href="login.css" />
</head>
<body>
    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <a href="viewa.php">Back to Login</a>
</body>
</html>
