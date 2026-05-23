<?php
session_start();
require "db.php";

if(isset($_POST['course_id'])){

    $student_id =
    $_SESSION['student_id'];

    $course_id =
    $_POST['course_id'];

    /* Duplicate Check */

    $check_sql = "

    SELECT *

    FROM registrations

    WHERE student_id = ?
    AND course_id = ?

    ";

    $stmt =
    mysqli_prepare($conn, $check_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $student_id,
        $course_id
    );

    mysqli_stmt_execute($stmt);

    $result =
    mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){

        echo "Already Registered";
        exit();
    }

    /* Insert */

    $insert_sql = "

    INSERT INTO registrations
    (student_id, course_id)

    VALUES (?, ?)

    ";

    $stmt =
    mysqli_prepare($conn, $insert_sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $student_id,
        $course_id
    );

    if(mysqli_stmt_execute($stmt)){

        echo "Course Registered Successfully";

    } else {

        echo "Something went wrong";
    }

}
?>