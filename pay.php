<?php
include "db.php";

if (isset($_POST['pay'])) {
    $student_id = $_POST['student_id'];

    $sql = "UPDATE students SET payment_status='PAID' WHERE student_id='$student_id'";
    mysqli_query($conn, $sql);

    echo "Payment processed.";
}
?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br>
    <button name="pay">Pay</button>
</form>
