<?php
include "./db_connection/constants.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = "SELECT * FROM person";
    $res = mysqli_query($con, $query);
    $showdata = "";

    while ($row = mysqli_fetch_assoc($res)) {
        $showdata .= "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['firstName']}</td>
            <td>{$row['lastName']}</td>
            <td>{$row['age']}</td>
            <td>
                <button class='btn-delete' data-id='{$row['id']}'>حذف</button>
                <button class='btn-Edite' data-id='{$row['id']}'>تعديل</button>
            </td> 
        </tr>
        ";
    }

    echo $showdata;
}
