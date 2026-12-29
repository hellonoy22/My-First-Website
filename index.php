<h2>School Integrated System</h2>

<a href="enroll.php">Enrollment System</a><br><br>
<a href="pay.php">Payment System</a><br><br>

<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM students");

echo "<h3>System Records</h3>";
echo "<table border='1'>
<tr>
<th>ID</th><th>Name</th><th>Course</th><th>Status</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['student_id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['course']}</td>
    <td>{$row['payment_status']}</td>
    </tr>";
}

echo "</table>";
?>
