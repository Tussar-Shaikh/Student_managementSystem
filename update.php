<?php
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    // Success alert and redirect
    echo "<script>
        alert('✅ Student updated successfully!');
        window.location.href='viewa.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Error updating student: ".$conn->error."');
        window.location.href='viewa.php';
    </script>";
}

$conn->close();
?>
