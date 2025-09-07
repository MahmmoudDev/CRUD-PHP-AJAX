<?php
include "./db_connection/constants.php";
if (isset($_POST['person_id']) && !empty($_POST['person_id'])) {
    $person_id = $_POST['person_id'];
    $query = "SELECT * FROM person WHERE id = $person_id";
    $res = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($res);

    echo json_encode($row);
} else {
    echo json_encode(['error' => 'ID not provided']);
}
