<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hash password using SHA256
    $hashed_password = hash('sha256', $password);

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Valid login
        $_SESSION['admin_username'] = $username;
        header("Location: viewa.php");
        exit();
    } else {
        // Invalid login
        echo "<script>
                alert('Invalid username or password.');
                window.location.href='admin_loginn.html';
              </script>";
        exit();
    }

    $stmt->close();
}
$conn->close();
?>
