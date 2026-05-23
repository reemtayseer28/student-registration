<?php
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}
require "db.php";

$sql = "
SELECT students.id,
       students.name,
       students.email,
       COUNT(registrations.id)
       AS total_courses
FROM students
LEFT JOIN registrations
ON students.id = registrations.student_id
GROUP BY students.id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">
    <title>Manage Students</title>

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

        <a href="manage-students.php" class="active">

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
        <h1>Manage Students</h1>

        <div class="table-box">

            <table>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered Courses</th>

                </tr>

                <?php while (
                    $row =
                    mysqli_fetch_assoc($result)
                ) { ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo $row['name']; ?>
                        </td>

                        <td>
                            <?php echo $row['email']; ?>
                        </td>

                        <td>
                            <?php echo $row['total_courses']; ?>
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