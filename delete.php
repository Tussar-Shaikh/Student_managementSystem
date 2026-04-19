<?php
session_start();

// Ensure only admin can access this
if (!isset($_SESSION['admin_username'])) {
    echo "Unauthorized access";
    exit();
}

$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    echo "Database connection failed";
    exit();
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Failed to delete student";
    }

    $stmt->close();
} else {
    echo "Invalid request";
}

$conn->close();
?>
