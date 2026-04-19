<?php
$message = "";
$show_message = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $show_message = true;

    $conn = new mysqli("localhost", "root", "", "student_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = trim($_POST['email']);
    $new_password = trim($_POST['new_password']);

    if (!empty($email) && !empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->close();
            $stmt = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_password, $email);

            if ($stmt->execute()) {
                $message = "✅ Password updated successfully! You can now <a href='login.html'>login</a>.";
            } else {
                $message = "❌ Error updating password. Please try again.";
            }
        } else {
            $message = "❌ Email not found.";
        }

        $stmt->close();
    } else {
        $message = "❌ Please fill in both fields.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        /* Reset and Body */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('image5.jpg') no-repeat center center/cover;
            position: relative;
        }

        /* Dark overlay for readability */
        body::before {
            content: "";
            position: absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.55);
            z-index: 0;
        }

        /* Container */
        .container {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.95);
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.35);
            width: 380px;
            max-width: 90%;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
            color: #555;
            text-align: left;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #66a6ff;
            box-shadow: 0 0 6px rgba(102, 166, 255, 0.4);
        }

        input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: transform 0.2s ease, opacity 0.3s ease;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
        }

        .container a {
            display: inline-block;
            margin-top: 15px;
            color: #2575fc;
            text-decoration: none;
            font-weight: 500;
        }

        .container a:hover {
            text-decoration: underline;
        }

        @media(max-width: 420px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Your Password</h2>

        <?php if ($show_message && !empty($message)): ?>
            <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="forgot_password.php" method="post">
            <label for="email">Registered Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your registered email" required />

            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required />

            <input type="submit" value="Reset Password" />
        </form>

        <a href="login.html">← Back to Login</a>
    </div>
</body>
</html>
