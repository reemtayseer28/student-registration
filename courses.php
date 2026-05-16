<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

include("config/db.php");
if(isset($_POST['register'])){

    $student_id = $_SESSION['student_id'];

    $course_id = $_POST['course_id'];

    // منع التكرار

    $check = "SELECT * FROM registrations
              WHERE student_id = ?
              AND course_id = ?";

    $stmt = mysqli_prepare($conn, $check);

    mysqli_stmt_bind_param($stmt,
                           "ii",
                           $student_id,
                           $course_id);

    mysqli_stmt_execute($stmt);

    $result_check =
    mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result_check) > 0){

        echo "<script>
                alert('Already Registered');
              </script>";

    } else {

        // فحص السعة

        $capacity_sql = "SELECT capacity
                         FROM courses
                         WHERE id = ?";

        $stmt_capacity =
        mysqli_prepare($conn,
                       $capacity_sql);

        mysqli_stmt_bind_param($stmt_capacity,
                               "i",
                               $course_id);

        mysqli_stmt_execute($stmt_capacity);

        $capacity_result =
        mysqli_stmt_get_result($stmt_capacity);

        $course =
        mysqli_fetch_assoc($capacity_result);

        $capacity = $course['capacity'];

        // عدد المسجلين

        $count_sql = "SELECT COUNT(*) AS total
                      FROM registrations
                      WHERE course_id = ?";

        $stmt_count =
        mysqli_prepare($conn,
                       $count_sql);

        mysqli_stmt_bind_param($stmt_count,
                               "i",
                               $course_id);

        mysqli_stmt_execute($stmt_count);

        $count_result =
        mysqli_stmt_get_result($stmt_count);

        $count =
        mysqli_fetch_assoc($count_result);
        // فحص المتطلبات السابقة

        $prerequisite_sql =
        "SELECT prerequisite_course_id
         FROM course_prerequisites
         WHERE course_id = ?";

        $stmt_pre =
        mysqli_prepare($conn,
                       $prerequisite_sql);

        mysqli_stmt_bind_param($stmt_pre,
                               "i",
                               $course_id);

        mysqli_stmt_execute($stmt_pre);

        $pre_result =
        mysqli_stmt_get_result($stmt_pre);

        $missing = false;

        while($pre =
              mysqli_fetch_assoc($pre_result)){

            $required_course =
            $pre['prerequisite_course_id'];

            $check_completed =
            "SELECT * FROM registrations
             WHERE student_id = ?
             AND course_id = ?";

            $stmt_completed =
            mysqli_prepare($conn,
                           $check_completed);

            mysqli_stmt_bind_param($stmt_completed,
                                   "ii",
                                   $student_id,
                                   $required_course);

            mysqli_stmt_execute($stmt_completed);

            $completed_result =
            mysqli_stmt_get_result($stmt_completed);

            if(mysqli_num_rows($completed_result) == 0){

                $missing = true;
            }
        }

        if($missing){

            echo "<script>
                    alert('Prerequisite Not Completed');
                  </script>";

        } else {
        if($count['total'] >= $capacity){

            echo "<script>
                    alert('Course is Full');
                  </script>";

        } else {

            // تسجيل المادة

            $sql = "INSERT INTO registrations(student_id, course_id)
                    VALUES(?, ?)";

            $stmt2 = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt2,
                                   "ii",
                                   $student_id,
                                   $course_id);

            if(mysqli_stmt_execute($stmt2)){

                echo "<script>
                        alert('Course Registered Successfully');
                      </script>";

            } else {

                echo "<script>
                        alert('Something went wrong');
                      </script>";
            }
        }
    }
}
}
$sql = "SELECT * FROM courses";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Courses</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="sidebar">

    <h2>Student Panel</h2>

    <a href="student-dashboard.php">Dashboard</a>

    <a href="courses.php" class="active">Courses</a>

    <a href="my-courses.php">My Courses</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <h1>Available Courses</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>Code</th>
                <th>Title</th>
                <th>Description</th>
                <th>Credits</th>
                <th>Capacity</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <tr>

                <td><?php echo $row['course_code']; ?></td>

                <td><?php echo $row['title']; ?></td>

                <td><?php echo $row['description']; ?></td>

                <td><?php echo $row['credits']; ?></td>

                <td><?php echo $row['capacity']; ?></td>

                <td>
                    <form method="POST">

    <input type="hidden"
           name="course_id"
           value="<?php echo $row['id']; ?>">

    <button type="submit"
            name="register"
            class="btn">
        Register
    </button>
</form>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>