<?php
include "db.php";

if (isset($_POST['enroll'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students VALUES ('$student_id','$name','$course','UNPAID')";
    mysqli_query($conn, $sql);

    echo "Student enrolled successfully.";
}
?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br>
    Name: <input type="text" name="name" required><br>
    Course: <input type="text" name="course" required><br>
    <button name="enroll">Enroll</button>
</form>
