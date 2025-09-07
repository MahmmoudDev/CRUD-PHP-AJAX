<?php
include "./db_connection/constants.php";
$person_id = $_POST['person_id'] ?? 0;
$Fname = $_POST['firstName'] ?? '';
$Lname = $_POST['lastName'] ?? '';
$age = $_POST['age'] ?? '';

$query = "UPDATE person SET firstName='$Fname', lastName='$Lname', age='$age' WHERE id=$person_id";
$res = mysqli_query($con, $query);

if ($res) {
    echo "Data Updated Successfully";
} else {
    echo "Error: " . mysqli_error($con);
}
