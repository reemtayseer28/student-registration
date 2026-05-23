<?php
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}
require "db.php";

/* Add Course */

if (isset($_POST['add_course'])) {

    $course_code = $_POST['course_code'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $credits = $_POST['credits'];
    $capacity = $_POST['capacity'];

    $sql = "INSERT INTO courses
            (course_code, title, description, credits, capacity)

            VALUES(?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $course_code,
        $title,
        $description,
        $credits,
        $capacity
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<script>
                alert('Course Added Successfully');
              </script>";

    } else {

        echo "<script>
                alert('Something went wrong');
              </script>";
    }
}

/* Delete Course */

if (isset($_POST['delete'])) {

    $course_id = $_POST['course_id'];

    $delete_sql = "DELETE FROM courses
                   WHERE id = ?";

    $stmt_delete =
        mysqli_prepare(
            $conn,
            $delete_sql
        );

    mysqli_stmt_bind_param(
        $stmt_delete,
        "i",
        $course_id
    );

    mysqli_stmt_execute($stmt_delete);

    echo "<script>
            alert('Course Deleted');
          </script>";
}

/* Fetch Courses */

$sql = "SELECT * FROM courses";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">

    <title>Manage Courses</title>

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

        <a href="manage-courses.php" class="active">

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
        <h1>Manage Courses</h1>

        <div class="box">

            <form method="POST">

                <input type="text" name="course_code" placeholder="Course Code" required>

                <input type="text" name="title" placeholder="Course Title" required>

                <input type="text" name="description" placeholder="Description" required>

                <input type="number" name="credits" placeholder="Credits" required>

                <input type="number" name="capacity" placeholder="Capacity" required>

                <button type="submit" name="add_course" class="add-btn">

                    Add Course

                </button>

            </form>

        </div>

        <div class="box">

            <table>

                <tr>

                    <th>Code</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Credits</th>
                    <th>Capacity</th>
                    <th>Action</th>

                </tr>

                <?php while (
                    $row =
                    mysqli_fetch_assoc($result)
                ) { ?>

                    <tr>

                        <td>
                            <?php echo $row['course_code']; ?>
                        </td>

                        <td>
                            <?php echo $row['title']; ?>
                        </td>

                        <td>
                            <?php echo $row['description']; ?>
                        </td>

                        <td>
                            <?php echo $row['credits']; ?>
                        </td>

                        <td>
                            <?php echo $row['capacity']; ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="course_id" value="<?php echo $row['id']; ?>">

                                <button type="submit" name="delete" class="delete-btn">

                                    Delete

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