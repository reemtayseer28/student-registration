<?php
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}
require "db.php";

/* Total Students */

$students_sql =
    "SELECT COUNT(*) AS total_students
 FROM students";

$students_result =
    mysqli_query($conn, $students_sql);

$students =
    mysqli_fetch_assoc($students_result);

/* Total Courses */

$courses_sql =
    "SELECT COUNT(*) AS total_courses
 FROM courses";

$courses_result =
    mysqli_query($conn, $courses_sql);

$courses =
    mysqli_fetch_assoc($courses_result);

/* Total Registrations */

$registrations_sql =
    "SELECT COUNT(*) AS total_registrations
 FROM registrations";

$registrations_result =
    mysqli_query($conn, $registrations_sql);

$registrations =
    mysqli_fetch_assoc($registrations_result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="styles.css">

</head>

<body>

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <a href="admin-dashboard.php" class="active">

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

        <a href="registration-overview.php">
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
        <h1>Admin Dashboard</h1>

        <div class="cards">

            <div class="card">

                <h3>Total Students</h3>

                <p>
                    <?php
                    echo $students['total_students'];
                    ?>
                </p>

            </div>

            <div class="card">

                <h3>Total Courses</h3>

                <p>
                    <?php
                    echo $courses['total_courses'];
                    ?>
                </p>

            </div>

            <div class="card">

                <h3>Total Registrations</h3>

                <p>
                    <?php
                    echo $registrations['total_registrations'];
                    ?>
                </p>

            </div>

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