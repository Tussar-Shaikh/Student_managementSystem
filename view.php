<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT name, email, course FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email, $course);
$stmt->fetch();
$stmt->close();
$conn->close();

$registered = isset($_GET['registered']) ? true : false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Registration</title>
<style>
    /* Full-page background image */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: url('image2.jpg') no-repeat center center/cover;
        position: relative;
    }

    /* Dark overlay for better readability */
    body::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 0;
    }

    .container {
        position: relative;
        z-index: 1;
        background: rgba(255,255,255,0.95);
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        width: 400px;
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
    }

    .success-msg {
        background: #d4edda;
        color: #155724;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background: #f4f4f4;
    }

    a {
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>

    <?php if($registered): ?>
        <p class="success-msg">🎉 Registration successful! You can now log in anytime.</p>
    <?php endif; ?>

    <table>
        <tr><th>Name</th><td><?php echo htmlspecialchars($name); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
        <tr><th>Course</th><td><?php echo htmlspecialchars($course); ?></td></tr>
    </table>

    <p><a href="logout.php" style="color:red;">Logout</a></p>
</div>
</body>
</html>
