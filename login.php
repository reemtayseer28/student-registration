<?php
session_start();

include("config/db.php");
include("language.php");
include("translations.php");
if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
if($email == "admin@gmail.com"){

    $_SESSION['admin'] = true;

    header("Location:
    admin-dashboard.php");

    exit();
}
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];

            header("Location: student-dashboard.php");
            exit();

        } else {

            echo "<script>alert('Wrong Password');</script>";
        }

    } else {

        echo "<script>alert('Email Not Found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>"
      dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="styles.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="login-page">
<div class="language-switch">

    <a href="?lang=en">English</a>

    |

    <a href="?lang=ar">العربية</a>

</div>
<div class="container">

    <h1>
<?php
echo $texts[$lang]['login'];

?>
</h1>
    <form method="POST">

        <div class="input-group">
           <label>
<?php
echo ($lang == 'ar') ? 'البريد الإلكتروني' : 'Email';
?>
</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>
<?php
echo ($lang == 'ar') ? 'كلمة المرور' : 'Password';
?>
</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">
<?php
echo ($lang == 'ar') ? 'تسجيل الدخول' : 'Login';
?>
        </button>

        <div class="footer">
           <?php
echo ($lang == 'ar')
? 'لا تملك حساب؟'
: "Don't have an account?";
?>
            <a href="signup.php"><?php
echo ($lang == 'ar')
? 'إنشاء حساب'
: 'Sign Up';
?></a>
        </div>

    </form>

</div>

</body>
</html>