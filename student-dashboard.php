<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="sidebar">
        <h2>Student Panel</h2>
        <a href="student-dashboard.php" class="active">Dashboard</a>
        <a href="courses.php">Courses</a>
        <a href="my-courses.php">My Courses</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="main">
        <button id="darkModeBtn" class="btn">
            🌙 Dark Mode
        </button>


        <div class="topbar">
            Welcome, <?php echo $_SESSION['student_name']; ?>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Registered Courses</h3>
                <p>4</p>
            </div>

            <div class="card">
                <h3>Total Credits</h3>
                <p>12</p>
            </div>

            <div class="card">
                <h3>Available Courses</h3>
                <p>18</p>
            </div>

        </div>

        <div class="section">
            <h2>Recent Registered Courses</h2>

            <table>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Status</th>
                   
                </tr>

                <tr>
                    <td>CS101</td>
                    <td>Introduction to Programming</td>
                    <td>Registered</td>
                    
                </tr>

                <tr>
                    <td>IT220</td>
                    <td>Database Systems</td>
                    <td>Registered</td>
                    

                <tr>
                    <td>SE310</td>
                    <td>Web Development</td>
                    <td>Registered</td>
                
                </tr>

            </table>

        </div>

    </div>
<script>
    window.onload = function () {
        const darkBtn =
            document.getElementById(
                "darkModeBtn"
            );
        darkBtn.addEventListener(
            "click",
            function () {
                document.body.classList.toggle(
                    "dark-mode"
                );
            });
    }
</script>
</body>

</html>