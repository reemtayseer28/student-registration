<?php 
require "db.php";
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
$sql = "
SELECT courses.*,
(courses.capacity - COUNT(registrations.id))
AS remaining_seats
FROM courses
LEFT JOIN registrations
ON courses.id = registrations.course_id
WHERE courses.title LIKE '%$search%'
OR courses.course_code LIKE '%$search%'
GROUP BY courses.id";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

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
        <button id="darkModeBtn" class="btn">
            🌙 Dark Mode
        </button>
        <h1>Available Courses</h1>
        <form method="GET" class="search-box">

            <input type="text" name="search" placeholder="Search courses...">

            <button type="submit" class="btn">

                Search

            </button>

        </form>
        <div class="table-box">

            <table>

                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Credits</th>
                    <th>Capacity</th>
                    <th>Remaining Seats</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?= $row['course_code']; ?></td>

                        <td><?= $row['title']; ?></td>

                        <td><?= $row['description']; ?></td>

                        <td><?= $row['credits']; ?></td>

                        <td><?= $row['capacity']; ?></td>
                        <td><?= $row['remaining_seats']; ?></td>
                        <td>
                            <button
class="btn register-btn"

data-id="<?php echo $row['id']; ?>">

Register

</button>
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
    <script>

const buttons =
document.querySelectorAll(
".register-btn"
);

buttons.forEach(button => {

    button.addEventListener(
    "click",

    function(){

        const courseId =
        this.dataset.id;

        fetch(
        "register-course.php",

        {
            method:"POST",

            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },

            body:
            "course_id=" + courseId
        }

        )

        .then(response =>
            response.text()
        )

        .then(data => {

            alert(data);

            location.reload();

        });

    });

});

</script>
</body>

</html>