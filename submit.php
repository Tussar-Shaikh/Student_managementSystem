<?php
session_start();

$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$course = trim($_POST['course']);
$password = trim($_POST['password']);

// List of valid courses (MUST match index.html options exactly)
$valid_courses = [
    "Web Development",
    "Database Management",
    "Data Structures",
    "Operating Systems",
    "Computer Networks",
    "Artificial Intelligent",
    "Machine Learning",
    "Cyber Security",
    "Engineering Ethics"
];

// Validate course selection
if (!in_array($course, $valid_courses)) {
    $error = "Invalid course selection. Please choose from the available courses only.";
} else {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute query
    $stmt = $conn->prepare("INSERT INTO students (name, email, course, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $course, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['student_id'] = $stmt->insert_id;
        $_SESSION['student_name'] = $name;

        // Redirect to dashboard after successful registration
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<?php if (isset($error)) : ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Registration Error</title>
    <link rel="stylesheet" href="submit.css" />
</head>
<body>
    <div class="error-msg">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <a href="index.html"><button>⬅ Back to Register</button></a>
</body>
</html>
<?php endif; ?>
