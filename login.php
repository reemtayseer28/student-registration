<?php
session_start();

require "db.php";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            /* Admin Login */

            if ($email == "admin@gmail.com") {

                $_SESSION['admin'] = true;

                header("Location: admin-dashboard.php");
                exit();
            }

            /* Student Login */

            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];

            header("Location: student-dashboard.php");
            exit();

        } else {

            echo "<script>
                    alert('Wrong Password');
                  </script>";
        }

    } else {

        echo "<script>
                alert('Email Not Found');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width,
               initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="styles.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body class="login">

    <div class="container">

        <h1>Login</h1>

        <form method="POST">

            <div class="input-group">

                <label>Email</label>

                <input type="email" name="email" required>

            </div>

            <div class="input-group">

                <label>Password</label>

                <input type="password" name="password" required>

            </div>

            <button type="submit" name="login" class="login-btn">

                Login

            </button>

            <div class="footer">

                Don't have an account?

                <a href="signup.php">
                    Sign Up
                </a>

            </div>

        </form>

    </div>

</body>

</html>