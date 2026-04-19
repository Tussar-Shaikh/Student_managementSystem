<?php
session_start();

// Only allow access if admin is logged in
if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_loginn.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all student records
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Students</title>
    <link rel="stylesheet" type="text/css" href="view.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Optional styling for Delete button */
        .delete {
            color: red;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .delete:hover {
            text-decoration: underline;
        }

        /* Message style */
        #message {
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Registered Students</h2>
        <p style="text-align: right;">
            Logged in as <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong> |
            <a href="logouta.php" style="color: red; text-decoration: none;">Logout</a>
        </p>

        <div id="message"></div>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr id='row-".htmlspecialchars($row['id'])."'>
                            <td>".htmlspecialchars($row['id'])."</td>
                            <td>".htmlspecialchars($row['name'])."</td>
                            <td>".htmlspecialchars($row['email'])."</td>
                            <td>".htmlspecialchars($row['course'])."</td>
                            <td>
                                <a class='edit' href='edit.php?id=".urlencode($row['id'])."'>Edit</a> | 
                                <a class='delete' data-id='".htmlspecialchars($row['id'])."'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No students found</td></tr>";
            }
            ?>
        </table>
    </div>

    <script>
    $(document).ready(function() {
        $(".delete").click(function(e) {
            e.preventDefault();

            let studentId = $(this).data("id");
            let confirmed = confirm("Are you sure you want to delete this student?");

            if (confirmed) {
                $.ajax({
                    url: "delete.php",
                    type: "POST",
                    data: { id: studentId },
                    success: function(response) {
                        if (response.trim() === "success") {
                            $("#row-" + studentId).fadeOut(500, function() {
                                $(this).remove();
                            });
                            $("#message").text("Student deleted successfully").css("color", "green");
                        } else {
                            $("#message").text("Error: " + response).css("color", "red");
                        }
                    },
                    error: function() {
                        $("#message").text("AJAX request failed.").css("color", "red");
                    }
                });
            }
        });
    });
    </script>
</body>
</html>

<?php $conn->close(); ?>
