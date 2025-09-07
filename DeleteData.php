<?php
include "./db_connection/constants.php";
if (isset($_POST['person_id'])) {
    $person_id = intval($_POST['person_id']);
    $query = "DELETE FROM person WHERE id ='$person_id'";
    $res = mysqli_query($con, $query);
    if ($res) {
        header("location: home.php");
        exit;
    } else {
        echo "حدث خطأ: " . mysqli_error($con);
    }
}