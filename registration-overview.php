<?php
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}
require "db.php";

$sql = "SELECT students.name AS student_name,
               courses.title AS course_title,
               registrations.registration_date

        FROM registrations

        INNER JOIN students
        ON registrations.student_id = students.id

        INNER JOIN courses
        ON registrations.course_id = courses.id

        ORDER BY registrations.registration_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">

    <title>Registration Overview</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <a href="admin-dashboard.php">
            Dashboard
        </a>

        <a href="manage-courses.php">
            Manage Courses
        </a>

        <a href="manage-prerequisites.php">
            Prerequisites
        </a>

        <a href="manage-students.php">
            Students
        </a>

        <a href="registration-overview.php" class="active">

            Registrations

        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

    <div class="main">
        <button id="darkModeBtn" class="btn">
            🌙 Dark Mode
        </button>
        <h1>Registration Overview</h1>

        <div class="box">

            <table>

                <tr>

                    <th>Student</th>
                    <th>Course</th>
                    <th>Date</th>

                </tr>

                <?php while (
                    $row =
                    mysqli_fetch_assoc($result)
                ) { ?>

                    <tr>

                        <td>
                            <?php echo $row['student_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['course_title']; ?>
                        </td>

                        <td>
                            <?php echo $row['registration_date']; ?>
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>
    <script>

        document.getElementById(
            "darkModeBtn"
        ).onclick = function () {

            document.body.classList.toggle(
                "dark-mode"
            );

        }

    </script>
</body>

</html>