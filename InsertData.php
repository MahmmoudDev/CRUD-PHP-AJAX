<?php
include "./db_connection/constants.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $Fname = trim($_POST['firstName'] ?? "");
    $Lname = trim($_POST['lastName'] ?? "");
    $age   = trim($_POST['age'] ?? "");

    if (empty($Fname) || empty($Lname) || empty($age)) {
        echo "All fields are required.";
        exit;
    }
    $query = "INSERT INTO `person` (firstName , lastName , age) VALUES('$Fname' , '$Lname' , '$age')";
    $res = mysqli_query($con, $query);
    if ($res) {
        echo "Data Inserted Successfully";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
