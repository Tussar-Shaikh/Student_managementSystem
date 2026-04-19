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
        $error = "❌ Incorrect password. Please try again.";
    }
} else {
    $error = "⚠️ User not found. Please register first.";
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
    <style>
        /* Full background image */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('imageee.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Centered error box */
        .error-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 350px;
            animation: fadeIn 0.6s ease-in-out;
        }

        .error-container h1 {
            font-size: 1.8rem;
            color: #d9534f;
            margin-bottom: 10px;
        }

        .error-msg {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            border-radius: 8px;
        }

        .back-btn {
            display: inline-block;
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background: #0056b3;
        }

        /* Smooth fade-in animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>Login Error</h1>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <a href="login.html" class="back-btn">🔙 Back to Login</a>
    </div>
</body>
</html>
