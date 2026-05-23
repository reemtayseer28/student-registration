<?php
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}
require "db.php";


if (isset($_POST['add'])) {

    $course_id = $_POST['course_id'];

    $prerequisite_id =
        $_POST['prerequisite_id'];

    $insert_sql = "

    INSERT INTO course_prerequisites
    (course_id, prerequisite_course_id)

    VALUES (?, ?)

    ";

    $stmt =
        mysqli_prepare($conn, $insert_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $course_id,
        $prerequisite_id
    );

    mysqli_stmt_execute($stmt);
}

/* Delete */

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $delete_sql = "

    DELETE FROM course_prerequisites

    WHERE id = ?

    ";

    $stmt =
        mysqli_prepare($conn, $delete_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $id
    );

    mysqli_stmt_execute($stmt);
}

/* Courses */

$courses_sql =
    "SELECT * FROM courses";

$courses_result =
    mysqli_query($conn, $courses_sql);

/* Prerequisites List */

$list_sql = "

SELECT course_prerequisites.id,

c1.title AS course_name,

c2.title AS prerequisite_name

FROM course_prerequisites

JOIN courses c1
ON course_prerequisites.course_id = c1.id

JOIN courses c2
ON course_prerequisites.prerequisite_course_id = c2.id

";

$list_result =
    mysqli_query($conn, $list_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">

    <title>Manage Prerequisites</title>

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

        <a href="manage-prerequisites.php" class="active">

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
        <h1>Manage Prerequisites</h1>

        <div class="box">

            <form method="POST">

                <label>Course</label>

                <select name="course_id" required>

                    <?php
                    mysqli_data_seek($courses_result, 0);

                    while (
                        $course =
                        mysqli_fetch_assoc($courses_result)
                    ) { ?>

                        <option value="<?php
                        echo $course['id']; ?>">

                            <?php
                            echo $course['title']; ?>

                        </option>

                    <?php } ?>

                </select>

                <label>Prerequisite</label>

                <select name="prerequisite_id" required>

                    <?php
                    mysqli_data_seek($courses_result, 0);

                    while (
                        $course =
                        mysqli_fetch_assoc($courses_result)
                    ) { ?>

                        <option value="<?php
                        echo $course['id']; ?>">

                            <?php
                            echo $course['title']; ?>

                        </option>

                    <?php } ?>

                </select>

                <button type="submit" name="add" class="add-btn">

                    Add Prerequisite

                </button>

            </form>

        </div>

        <br>

        <div class="table-box">

            <table>

                <tr>

                    <th>ID</th>
                    <th>Course</th>
                    <th>Prerequisite</th>
                    <th>Action</th>

                </tr>

                <?php while (
                    $row =
                    mysqli_fetch_assoc($list_result)
                ) { ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo $row['course_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['prerequisite_name']; ?>
                        </td>

                        <td>

                            <a href="?delete=<?php
                            echo $row['id']; ?>" onclick="return confirm(
                    'Delete prerequisite?')">

                                Delete

                            </a>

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