<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

require "db.php";
if (isset($_POST['drop'])) {

    $registration_id = $_POST['registration_id'];

    $sql = "DELETE FROM registrations
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $registration_id
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<script>
                alert('Course Dropped Successfully');
                window.location.href='my-courses.php';
              </script>";

    } else {

        echo "<script>
                alert('Something went wrong');
              </script>";
    }
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT registrations.id AS registration_id,
               courses.course_code,
               courses.title,
               courses.credits
        FROM registrations
        INNER JOIN courses
        ON registrations.course_id = courses.id
        WHERE registrations.student_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $student_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <div class="sidebar">

        <h2>Student Panel</h2>

        <a href="student-dashboard.php">Dashboard</a>

        <a href="courses.php">Courses</a>

        <a href="my-courses.php" class="active">
            My Courses
        </a>

        <a href="logout.php">Logout</a>

    </div>

    <div class="main">
        <button id="darkModeBtn" class="btn">
            🌙 Dark Mode
        </button>
        <h1>My Registered Courses</h1>

        <div class="table-box">

            <table>

                <tr>
                    <th>Code</th>
                    <th>Course Title</th>
                    <th>Credits</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['course_code']; ?>
                        </td>

                        <td>
                            <?php echo $row['title']; ?>
                        </td>

                        <td>
                            <?php echo $row['credits']; ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="registration_id" value="<?php echo $row['registration_id']; ?>">

                                <button type="submit" name="drop" class="drop-btn">

                                    Drop

                                </button>

                            </form>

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